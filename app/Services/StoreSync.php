<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * haremsstore.com ürünlerini WooCommerce Store API'den (wp-json/wc/store/v1/products) çeker.
 * Herkese açık uç nokta: anahtar gerekmez. Fiyat bilgisi kaydedilmez.
 * Paneldeki seçimler (öne çıkan, gizli, sıra, çeviriler) eşitlemede korunur.
 */
class StoreSync
{
    public const PER_PAGE = 100;

    /** @return array{created:int,updated:int,removed:int} */
    public function run(): array
    {
        $base = config('site.store_url').'/wp-json/wc/store/v1/products';
        $seen = [];
        $created = $updated = 0;
        $page = 1;

        do {
            $res = Http::timeout(30)->retry(2, 2000)->acceptJson()
                ->withUserAgent('HaremsKozmetik-Vitrin/1.0')
                ->get($base, ['per_page' => self::PER_PAGE, 'page' => $page, 'orderby' => 'menu_order', 'order' => 'asc']);

            if (! $res->successful() || ! is_array($res->json())) {
                throw new RuntimeException("Mağaza yanıt vermedi (sayfa $page, HTTP {$res->status()}).");
            }

            foreach ($res->json() as $item) {
                if (empty($item['id']) || empty($item['permalink'])) {
                    continue;
                }
                $seen[] = (int) $item['id'];
                $product = Product::firstOrNew(['woo_id' => (int) $item['id']]);
                $product->exists ? $updated++ : $created++;

                $categories = collect($item['categories'] ?? [])->map(fn ($c) => [
                    'slug' => (string) ($c['slug'] ?? ''),
                    'name' => $this->clean($c['name'] ?? ''),
                ])->filter(fn ($c) => $c['slug'] !== '')->values()->all();

                $product->fill([
                    'slug' => (string) ($item['slug'] ?? $item['id']),
                    'name' => array_merge((array) $product->name, ['tr' => $this->clean($item['name'] ?? '')]),
                    'short_description' => array_merge((array) $product->short_description, ['tr' => $this->clean($item['short_description'] ?? '', 300)]),
                    'permalink' => (string) $item['permalink'],
                    'image' => $item['images'][0]['src'] ?? null,
                    'categories' => $categories,
                    'category_slugs' => ','.implode(',', array_column($categories, 'slug')).',',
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

        Setting::put('store_sync', ['at' => now()->toIso8601String(), 'count' => count($seen)]);
        Log::info('Mağaza eşitlendi', compact('created', 'updated', 'removed'));

        return compact('created', 'updated', 'removed');
    }

    protected function clean(string $html, ?int $limit = null): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return $limit ? \Illuminate\Support\Str::limit($text, $limit) : $text;
    }
}
