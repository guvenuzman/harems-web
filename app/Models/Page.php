<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasTranslations;

    protected $guarded = [];

    protected array $translatable = ['title', 'excerpt', 'body', 'seo_title', 'seo_description'];

    protected $casts = ['is_active' => 'boolean'];

    public static function bySlug(string $slug): ?self
    {
        return static::where('slug', $slug)->where('is_active', true)->first();
    }
}
