<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class StoreCategory extends Model
{
    protected $guarded = [];

    protected $casts = [
        'synced_at' => 'datetime',
    ];

    public function scopeRoots(Builder $q): Builder
    {
        return $q->listed()->where('parent_woo_id', 0);
    }

    public function scopeListed(Builder $q): Builder
    {
        $excluded = static::excludedSlugs();

        return $q->where('product_count', '>', 0)
            ->when($excluded, fn (Builder $w) => $w->whereNotIn('slug', $excluded))
            ->orderBy('sort')->orderBy('name');
    }

    /** Yapılandırmadaki kategoriler ve onların alt kategorileri. */
    public static function excludedSlugs(): array
    {
        $configured = array_values(array_filter(config('site.excluded_category_slugs', [])));
        if (! $configured) {
            return [];
        }

        $all = static::query()->get(['woo_id', 'parent_woo_id', 'slug']);
        $ids = $all->whereIn('slug', $configured)->pluck('woo_id')->map(fn ($id) => (int) $id)->all();
        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($all as $row) {
                if (in_array((int) $row->parent_woo_id, $ids, true) && ! in_array((int) $row->woo_id, $ids, true)) {
                    $ids[] = (int) $row->woo_id;
                    $changed = true;
                }
            }
        }

        return array_values(array_unique(array_merge($configured, $all->whereIn('woo_id', $ids)->pluck('slug')->all())));
    }

    /** Bu kategori ve alt kategorilerinin kısa adları. */
    public function descendantSlugs(): array
    {
        $all = static::query()->get(['woo_id', 'parent_woo_id', 'slug']);
        $ids = [$this->woo_id];
        $changed = true;
        while ($changed) {
            $changed = false;
            foreach ($all as $row) {
                if (in_array((int) $row->parent_woo_id, $ids, true) && ! in_array((int) $row->woo_id, $ids, true)) {
                    $ids[] = (int) $row->woo_id;
                    $changed = true;
                }
            }
        }

        return $all->whereIn('woo_id', $ids)->pluck('slug')->all();
    }

    public function children(): Collection
    {
        return static::listed()->where('parent_woo_id', $this->woo_id)->get();
    }

    public function showOnHome(): bool
    {
        return (bool) config('site.home_category_tiles.'.$this->slug.'.home', true);
    }

    public function homeLabel(): string
    {
        return $this->homeText('label') ?: $this->name;
    }

    public function homeSubtitle(): ?string
    {
        return $this->homeText('subtitle');
    }

    protected function homeText(string $field): ?string
    {
        $values = config('site.home_category_tiles.'.$this->slug.'.'.$field, []);
        if (! is_array($values)) {
            return null;
        }
        $locale = app()->getLocale();
        $value = $values[$locale] ?? null;
        if (blank($value) && in_array($locale, ['ru', 'ar'], true)) {
            $value = $values['en'] ?? null;
        }
        $value ??= $values[config('site.default_locale')] ?? null;

        return filled($value) ? (string) $value : null;
    }
}
