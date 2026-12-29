<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $social = Setting::get('social', []);
        if (! is_array($social)) {
            $social = [];
        }

        foreach (config('site.social', []) as $network => $url) {
            if (blank($social[$network] ?? null)) {
                $social[$network] = $url;
            }
        }

        Setting::put('social', $social);
    }

    public function down(): void
    {
        // Sosyal adresler panelden değiştirilebilir; geri alınmaz.
    }
};
