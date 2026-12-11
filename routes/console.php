<?php

use Illuminate\Support\Facades\Schedule;

// cPanel cron: her dakika `php artisan schedule:run` çalıştırılır; vitrin saatte bir eşitlenir.
Schedule::command('store:sync')->hourly()->withoutOverlapping();
