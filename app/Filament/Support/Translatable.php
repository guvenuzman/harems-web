<?php

namespace App\Filament\Support;

use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class Translatable
{
    /**
     * Her dil için bir sekme üretir. $fields, dil kodunu alıp o dile ait alanları döndürür.
     * Alan adları "title.tr", "title.en" gibi JSON yollarıdır.
     */
    public static function tabs(callable $fields, string $label = 'İçerik'): Tabs
    {
        $tabs = [];
        foreach (config('site.locales') as $code => $meta) {
            $enabled = in_array($code, config('site.enabled_locales'), true);
            $tabs[] = Tab::make($meta['short'])
                ->label($meta['name'].($enabled ? '' : ' (yayında değil)'))
                ->schema($fields($code));
        }

        return Tabs::make($label)->tabs($tabs)->columnSpanFull();
    }

    public static function required(string $locale): bool
    {
        return $locale === config('site.default_locale');
    }
}
