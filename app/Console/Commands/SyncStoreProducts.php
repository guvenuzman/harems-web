<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Services\StoreSync;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('store:sync {--if-due : Son başarılı eşitlemeden 72 saat geçmediyse atla}')]
#[Description('haremsstore.com ürün ve kategorilerini vitrine çeker')]
class SyncStoreProducts extends Command
{
    public function handle(StoreSync $sync): int
    {
        if ($this->option('if-due') && ! $this->due()) {
            $this->info('Son eşitlemenin üzerinden 72 saat geçmedi, atlandı.');

            return self::SUCCESS;
        }

        try {
            $r = $sync->run();
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
        $this->info("Yeni: {$r['created']}, güncellenen: {$r['updated']}, kaldırılan: {$r['removed']}, kategori: {$r['categories']}");

        return self::SUCCESS;
    }

    protected function due(): bool
    {
        $at = Setting::get('store_sync.at');
        if (! $at) {
            return true;
        }

        return Carbon::parse($at)->lte(now()->subHours(72));
    }
}
