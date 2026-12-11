<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Her yayındaki dil için aynı rotalar: tr kökte, diğerleri /en, /ar, /ru önekiyle.
foreach (config('site.enabled_locales') as $loc) {
    Route::middleware(SetLocale::class.':'.$loc)
        ->prefix($loc === config('site.default_locale') ? '' : $loc)
        ->name($loc.'.')
        ->group(function () use ($loc) {
            Route::get('/', [SiteController::class, 'home'])->name('home');
            Route::get(lslug('products', $loc).'/{collection?}', [SiteController::class, 'products'])->name('products');
            Route::get(lslug('brand', $loc), [SiteController::class, 'brand'])->name('brand');
            Route::get(lslug('stores', $loc), [SiteController::class, 'stores'])->name('stores');
            Route::get(lslug('world', $loc), [SiteController::class, 'world'])->name('world');
            Route::get(lslug('dealer', $loc), [SiteController::class, 'dealer'])->name('dealer');
            Route::post(lslug('dealer', $loc), [FormController::class, 'dealer'])->middleware('throttle:5,10')->name('dealer.store');
            Route::get(lslug('distributor', $loc), [SiteController::class, 'distributor'])->name('distributor');
            Route::post(lslug('distributor', $loc), [FormController::class, 'distributor'])->middleware('throttle:5,10')->name('distributor.store');
            Route::get(lslug('contact', $loc), [SiteController::class, 'contact'])->name('contact');
            // Panelden eklenen serbest sayfalar (KVKK, çerez politikası vb.) en sonda.
            Route::get('{slug}', [SiteController::class, 'page'])
                ->where('slug', '(?!(?:en|ar|ru|admin|livewire|filament|up|uploads|css|js|fonts|img)$)[a-z0-9-]+')
                ->name('page');
        });
}

Route::get('sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
