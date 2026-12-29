<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $channels = [
            'haremsstore.com' => ['url' => 'https://haremsstore.com', 'logo' => 'img/channels/haremsstore.webp', 'sort' => 0],
            'Trendyol' => ['url' => 'https://www.trendyol.com/magaza/haremsstore-m-230506', 'logo' => 'img/channels/trendyol.svg', 'sort' => 1],
            'Hepsiburada' => ['url' => 'https://www.hepsiburada.com/magaza/haremsstore', 'logo' => 'img/channels/hepsiburada.svg', 'sort' => 2],
            'N11' => ['url' => 'https://www.n11.com/', 'logo' => 'img/channels/n11.svg', 'sort' => 3],
            'Farmazon' => ['url' => 'https://www.farmazon.com.tr/', 'logo' => 'img/channels/farmazon.svg', 'sort' => 4],
            'Rossmann' => ['url' => 'https://www.rossmann.com.tr/', 'logo' => 'img/channels/rossmann.svg', 'sort' => 5],
        ];

        DB::table('sales_channels')->where('name', 'Eczaneler')->delete();

        $gratis = DB::table('sales_channels')->where('name', 'Gratis')->first();
        if ($gratis) {
            DB::table('sales_channels')->where('id', $gratis->id)->update([
                'name' => 'Rossmann',
                'url' => $channels['Rossmann']['url'],
                'logo' => $channels['Rossmann']['logo'],
                'sort' => 5,
                'is_active' => true,
                'updated_at' => now(),
            ]);
        }

        foreach ($channels as $name => $channel) {
            $row = DB::table('sales_channels')->where('name', $name)->first();
            if ($row) {
                DB::table('sales_channels')->where('id', $row->id)->update($channel + [
                    'is_active' => true,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('sales_channels')->insert($channel + [
                    'name' => $name,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Önceki kanal listesi geri yazılmaz.
    }
};
