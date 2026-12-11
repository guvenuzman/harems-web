<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Yönetici hesabı .env içindeki ADMIN_EMAIL / ADMIN_PASSWORD ile açılır.
     * Şifre verilmezse rastgele üretilir ve bir kez ekrana yazılır.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        if ($email && ! User::where('email', $email)->exists()) {
            $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);
            User::create(['name' => 'Yönetici', 'email' => $email, 'password' => $password]);
            $this->command?->info("Yönetici hesabı: $email".(env('ADMIN_PASSWORD') ? '' : "  Şifre: $password"));
        }

        $this->call(ContentSeeder::class);
    }
}
