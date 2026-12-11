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
        'synced_at' => 'datetime',
    ];

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_hidden', false)->orderByDesc('is_featured')->orderBy('sort')->orderBy('id');
    }

    /** Koleksiyonun WooCommerce kategorilerinden birine giren ürünler. */
    public function scopeInCollection(Builder $q, ProductGroup $group): Builder
    {
        $slugs = array_filter(array_map('trim', explode(',', (string) $group->woo_category)));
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

    /** Satın al bağlantısı: mağazadaki ürün sayfası, kaynağı belli olsun diye utm ile. */
    public function buyUrl(): string
    {
        $sep = str_contains($this->permalink, '?') ? '&' : '?';

        return $this->permalink.$sep.'utm_source=haremskozmetik.com&utm_medium=referral&utm_campaign=vitrin';
    }
}
