<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Setting;
use App\Models\StoreCategory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * haremsstore.com ürün ve kategorilerini WooCommerce Store API'den çeker.
 * Herkese açık uç nokta: anahtar gerekmez. Fiyat yalnızca mağaza verdiyse kaydedilir.
 * Paneldeki seçimler (öne çıkan, gizli, sıra, çeviriler) eşitlemede korunur.
 */
class StoreSync
{
    public const PER_PAGE = 100;

    /** @return array{created:int,updated:int,removed:int,categories:int} */
    public function run(): array
    {
        $categories = $this->syncCategories();
        $base = config('site.store_url').'/wp-json/wc/store/v1/products';
        $seen = [];
        $created = $updated = 0;
        $page = 1;

        do {
            $res = $this->get($base, ['per_page' => self::PER_PAGE, 'page' => $page, 'orderby' => 'menu_order', 'order' => 'asc']);

            foreach ($res->json() as $item) {
                if (empty($item['id']) || empty($item['permalink'])) {
                    continue;
                }
                $seen[] = (int) $item['id'];
                $product = Product::firstOrNew(['woo_id' => (int) $item['id']]);
                $product->exists ? $updated++ : $created++;

                $itemCategories = collect($item['categories'] ?? [])->map(fn ($c) => [
                    'slug' => (string) ($c['slug'] ?? ''),
                    'name' => $this->clean($c['name'] ?? ''),
                    'link' => (string) ($c['link'] ?? ''),
                ])->filter(fn ($c) => $c['slug'] !== '')->values()->all();

                $prices = is_array($item['prices'] ?? null) ? $item['prices'] : [];
                $range = is_array($prices['price_range'] ?? null) ? $prices['price_range'] : [];

                $product->fill([
                    'slug' => (string) ($item['slug'] ?? $item['id']),
                    'name' => array_merge((array) $product->name, ['tr' => $this->clean($item['name'] ?? '')]),
                    'short_description' => array_merge((array) $product->short_description, ['tr' => $this->clean($item['short_description'] ?? '', 300)]),
                    'permalink' => (string) $item['permalink'],
                    'image' => $item['images'][0]['src'] ?? null,
                    'price' => $this->minor($prices['price'] ?? null),
                    'regular_price' => $this->minor($prices['regular_price'] ?? null),
                    'price_min' => $this->minor($range['min_amount'] ?? null),
                    'price_max' => $this->minor($range['max_amount'] ?? null),
                    'currency_code' => $this->nullableString($prices['currency_code'] ?? null, 8),
                    'currency_minor_unit' => isset($prices['currency_minor_unit']) ? (int) $prices['currency_minor_unit'] : null,
                    'currency_prefix' => $this->currencyAffix($prices['currency_prefix'] ?? null),
                    'currency_suffix' => $this->currencyAffix($prices['currency_suffix'] ?? null),
                    'on_sale' => (bool) ($item['on_sale'] ?? false),
                    'categories' => $itemCategories,
                    'category_slugs' => ','.implode(',', array_column($itemCategories, 'slug')).',',
                    'in_stock' => (bool) ($item['is_in_stock'] ?? true),
                    'synced_at' => now(),
                ]);
                if (! $product->exists) {
                    $product->sort = $created;
                }
                $product->save();
            }

            $totalPages = (int) ($res->header('X-WP-TotalPages') ?: 1);
            $page++;
        } while ($page <= $totalPages && $page <= 50);

        // Mağazadan kalkan ürünleri sil; boş yanıtta hiçbir şeye dokunma.
        $removed = $seen ? Product::whereNotIn('woo_id', $seen)->delete() : 0;

        $this->fillCategoryImages();

        Setting::put('store_sync', [
            'at' => now()->toIso8601String(),
            'count' => count($seen),
            'categories' => $categories,
        ]);
        Log::info('Mağaza eşitlendi', compact('created', 'updated', 'removed', 'categories'));

        return compact('created', 'updated', 'removed', 'categories');
    }

    protected function syncCategories(): int
    {
        $base = config('site.store_url').'/wp-json/wc/store/v1/products/categories';
        $seen = [];
        $page = 1;

        do {
            $res = $this->get($base, ['per_page' => self::PER_PAGE, 'page' => $page]);
            $batch = $res->json();
            foreach ($batch as $item) {
                if (empty($item['id']) || empty($item['slug']) || empty($item['permalink'])) {
                    continue;
                }
                $seen[] = (int) $item['id'];
                $image = is_array($item['image'] ?? null) ? ($item['image']['src'] ?? null) : null;
                StoreCategory::updateOrCreate(
                    ['woo_id' => (int) $item['id']],
                    [
                        'slug' => (string) $item['slug'],
                        'name' => $this->clean($item['name'] ?? ''),
                        'permalink' => (string) $item['permalink'],
                        'parent_woo_id' => (int) ($item['parent'] ?? 0),
                        'product_count' => (int) ($item['count'] ?? 0),
                        'image' => $image ?: null,
                        'sort' => count($seen),
                        'synced_at' => now(),
                    ]
                );
            }
            $page++;
        } while (count($batch) === self::PER_PAGE && $page <= 20);

        if ($seen) {
            StoreCategory::whereNotIn('woo_id', $seen)->delete();
        }

        return count($seen);
    }

    /** Kategori görseli yoksa, o kategorideki ilk ürün görselini kullan. */
    protected function fillCategoryImages(): void
    {
        $products = Product::query()->whereNotNull('image')->orderBy('sort')->get(['image', 'category_slugs']);
        foreach (StoreCategory::query()->where(fn ($q) => $q->whereNull('image')->orWhere('image', ''))->get() as $category) {
            $match = $products->first(fn (Product $p) => str_contains((string) $p->category_slugs, ','.$category->slug.','));
            if ($match?->image) {
                $category->update(['image' => $match->image]);
            }
        }
    }

    protected function get(string $url, array $query)
    {
        $res = Http::timeout(30)->retry(2, 2000)->acceptJson()
            ->withUserAgent('HaremsKozmetik-Vitrin/1.0')
            ->get($url, $query);

        if (! $res->successful() || ! is_array($res->json())) {
            throw new RuntimeException("Mağaza yanıt vermedi (HTTP {$res->status()}).");
        }

        return $res;
    }

    protected function minor(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        $value = (string) $value;

        return preg_match('/^\d+$/', $value) ? (int) $value : null;
    }

    protected function nullableString(mixed $value, int $max): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : mb_substr($value, 0, $max);
    }

    /** Para birimi öneki boşluk taşıyabilir (ör. "₺ "). */
    protected function currencyAffix(mixed $value): ?string
    {
        $value = (string) $value;

        return $value === '' ? null : mb_substr($value, 0, 16);
    }

    protected function clean(string $html, ?int $limit = null): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return $limit ? \Illuminate\Support\Str::limit($text, $limit) : $text;
    }
}
