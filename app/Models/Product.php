<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasTranslations;

    protected $guarded = [];

    protected array $translatable = ['name', 'short_description'];

    protected $casts = [
        'categories' => 'array',
        'in_stock' => 'boolean',
        'is_featured' => 'boolean',
        'is_hidden' => 'boolean',
        'on_sale' => 'boolean',
        'synced_at' => 'datetime',
    ];

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_hidden', false)->listedOnSite()->orderByDesc('is_featured')->orderBy('sort')->orderBy('id');
    }

    /** Yalnızca gizlenen kategorilerde duran ürünleri siteden çıkarır. */
    public function scopeListedOnSite(Builder $q): Builder
    {
        $excluded = StoreCategory::excludedSlugs();
        if (! $excluded) {
            return $q;
        }

        $hidden = static::query()->get(['id', 'categories'])->filter(function (self $product) use ($excluded) {
            $slugs = collect($product->categories ?? [])->pluck('slug')->filter()->all();

            return $slugs && ! array_diff($slugs, $excluded);
        })->pluck('id');

        return $hidden->isEmpty() ? $q : $q->whereNotIn('id', $hidden);
    }

    /** Koleksiyonun WooCommerce kategorilerinden birine giren ürünler. */
    public function scopeInCollection(Builder $q, ProductGroup $group): Builder
    {
        $slugs = array_filter(array_map('trim', explode(',', (string) $group->woo_category)));

        return $q->inCategorySlugs($slugs);
    }

    /** Verilen kategori kısa adlarından birine giren ürünler. */
    public function scopeInCategorySlugs(Builder $q, array $slugs): Builder
    {
        $slugs = array_values(array_filter($slugs));
        if (! $slugs) {
            return $q->whereRaw('1 = 0');
        }

        return $q->where(function (Builder $w) use ($slugs) {
            foreach ($slugs as $slug) {
                $w->orWhere('category_slugs', 'like', '%,'.$slug.',%');
            }
        });
    }

    public function categoryName(): ?string
    {
        return $this->categories[0]['name'] ?? null;
    }

    /** Mağazadaki ürün sayfasının adresi. */
    public function buyUrl(): string
    {
        return (string) $this->permalink;
    }

    /** Mağazanın verdiği fiyat. Yoksa null; tutar uydurulmaz. */
    public function priceLabel(): ?string
    {
        if ($this->price_min !== null && $this->price_max !== null && (int) $this->price_min !== (int) $this->price_max) {
            return $this->formatMinor((int) $this->price_min).' – '.$this->formatMinor((int) $this->price_max);
        }
        if ($this->price === null) {
            return null;
        }

        return $this->formatMinor((int) $this->price);
    }

    public function regularPriceLabel(): ?string
    {
        if (! $this->on_sale || $this->regular_price === null || $this->price === null) {
            return null;
        }
        if ((int) $this->regular_price === (int) $this->price) {
            return null;
        }

        return $this->formatMinor((int) $this->regular_price);
    }

    protected function formatMinor(int $minor): string
    {
        $digits = $this->currency_minor_unit ?? 2;
        $amount = number_format($minor / (10 ** $digits), $digits, ',', '.');
        $prefix = (string) ($this->currency_prefix ?? '');
        $suffix = (string) ($this->currency_suffix ?? '');
        if ($prefix === '' && $suffix === '' && $this->currency_code) {
            $suffix = ' '.$this->currency_code;
        }

        return $prefix.$amount.$suffix;
    }
}
