<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        $home = Setting::get('home', []);
        if (! is_array($home)) {
            $home = [];
        }

        $current = collect($home['hero_slides'] ?? [])->filter(fn ($slide) => filled($slide['image'] ?? null))->values();
        if ($current->isNotEmpty() && ! $this->isPreviousDefault($current->all())) {
            return;
        }

        $home['hero_slides'] = $this->slides();
        Setting::put('home', $home);
    }

    public function down(): void
    {
        // Kampanya slaytları geri alınmaz; panelden değiştirilebilir.
    }

    /** @param  array<int, array<string, mixed>>  $slides */
    protected function isPreviousDefault(array $slides): bool
    {
        if (count($slides) !== 4) {
            return false;
        }

        foreach ($slides as $i => $slide) {
            $image = (string) ($slide['image'] ?? '');
            if (! str_contains($image, 'slide-'.($i + 1))) {
                return false;
            }
        }

        return true;
    }

    /** @return array<int, array<string, string>> */
    protected function slides(): array
    {
        $dir = public_path('uploads/home');
        File::ensureDirectoryExists($dir);

        $slides = [];
        foreach (config('site.hero_slides') as $i => $slide) {
            $file = 'banner-'.($i + 1).'.webp';
            $source = public_path($slide['image']);
            if (is_file($source)) {
                File::copy($source, $dir.'/'.$file);
            }
            $row = [
                'image' => 'home/'.$file,
                'image_mobile' => $slide['image_mobile'],
                'url' => $slide['url'],
                'alt' => $slide['alt'],
            ];
            if (filled($slide['image_wide'] ?? null)) {
                $row['image_wide'] = $slide['image_wide'];
            }
            $slides[] = $row;
        }

        return $slides;
    }
};
