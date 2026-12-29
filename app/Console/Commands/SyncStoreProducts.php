<?php

namespace App\Console\Commands;

use App\Services\StoreSync;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('store:sync')]
#[Description('haremsstore.com ürün ve kategorilerini vitrine çeker')]
class SyncStoreProducts extends Command
{
    public function handle(StoreSync $sync): int
    {
        try {
            $r = $sync->run();
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
        $this->info("Yeni: {$r['created']}, güncellenen: {$r['updated']}, kaldırılan: {$r['removed']}, kategori: {$r['categories']}");

        return self::SUCCESS;
    }
}
