<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Fair extends Model
{
    use HasTranslations;

    protected $guarded = [];

    protected array $translatable = ['title', 'body'];

    protected $casts = ['date' => 'date', 'images' => 'array', 'is_active' => 'boolean'];

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort');
    }
}
