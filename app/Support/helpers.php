<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Route;

if (! function_exists('lroute')) {
    /** Geçerli (veya verilen) dildeki adlandırılmış rotanın adresi. */
    function lroute(string $name, mixed $params = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($locale.'.'.$name, $params);
    }
}

if (! function_exists('lslug')) {
    /** config('site.slugs') içindeki adres parçasını dile göre döndürür. ar/ru İngilizceyi kullanır. */
    function lslug(string $key, string $locale): string
    {
        $slugs = config("site.slugs.$key");

        return $slugs[$locale] ?? $slugs['en'];
    }
}

if (! function_exists('social_links')) {
    /**
     * Dolu sosyal medya adresleri. Panel kaydı yoksa yapılandırmadaki varsayılanlar kullanılır.
     *
     * @return array<string, string>
     */
    function social_links(): array
    {
        $saved = \App\Models\Setting::get('social');
        $source = is_array($saved) ? $saved : config('site.social', []);
        $links = [];
        foreach (['instagram', 'facebook', 'youtube', 'linkedin', 'tiktok', 'x'] as $network) {
            $url = $source[$network] ?? null;
            if (filled($url)) {
                $links[$network] = (string) $url;
            }
        }

        return $links;
    }
}

if (! function_exists('setting')) {
    /** Panelden yönetilen ayar ("contact.phone" gibi). */
    function setting(string $key, mixed $default = null): mixed
    {
        $value = Setting::get($key);

        return blank($value) ? $default : $value;
    }
}

if (! function_exists('tsetting')) {
    /** Çok dilli ayar ("home.title" gibi): geçerli dilin metni, boşsa $fallback (çeviri dosyasındaki varsayılan). */
    function tsetting(string $key, ?string $fallback = null): ?string
    {
        $locale = app()->getLocale();
        $value = Setting::get("$key.$locale");
        if (blank($value) && in_array($locale, ['ru', 'ar'], true)) {
            $value = Setting::get("$key.en");
        }

        return filled($value) ? $value : $fallback;
    }
}

if (! function_exists('alternate_urls')) {
    /** Geçerli sayfanın yayındaki tüm dillerdeki adresleri (hreflang ve dil seçici için). */
    function alternate_urls(): array
    {
        $route = Route::current();
        $name = $route?->getName();
        if (! $name || ! str_contains($name, '.')) {
            return [];
        }
        [, $base] = explode('.', $name, 2);
        $urls = [];
        foreach (config('site.enabled_locales') as $loc) {
            if (Route::has("$loc.$base")) {
                $urls[$loc] = route("$loc.$base", $route->parameters());
            }
        }

        return $urls;
    }
}

if (! function_exists('upload_url')) {
    function upload_url(?string $path): ?string
    {
        return $path ? asset('uploads/'.ltrim($path, '/')) : null;
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $text = null): string
    {
        $number = preg_replace('/\D/', '', (string) setting('contact.whatsapp', '905548829717'));

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }
}
