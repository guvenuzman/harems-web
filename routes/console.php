<?php

use Illuminate\Support\Facades\Schedule;

// cPanel cron: her dakika `php artisan schedule:run`.
// Vitrin her gece 03:15'te kontrol edilir; son başarılı eşitlemeden 72 saat geçmediyse mağazaya gidilmez.
Schedule::command('store:sync --if-due')->dailyAt('03:15')->timezone('Europe/Istanbul')->withoutOverlapping();
