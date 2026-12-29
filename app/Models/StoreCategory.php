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
        return $q->where('parent_woo_id', 0)->where('product_count', '>', 0)->orderBy('sort')->orderBy('name');
    }

    public function scopeListed(Builder $q): Builder
    {
        return $q->where('product_count', '>', 0)->orderBy('sort')->orderBy('name');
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
}
