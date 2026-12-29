<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Setting;
use App\Services\StoreSync;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;

class ManageProducts extends ManageRecords
{
    protected static string $resource = ProductResource::class;

    public function getSubheading(): ?string
    {
        $last = Setting::get('store_sync.at');

        return 'Ürünler ve kategoriler '.config('site.store_url').' adresinden üç günde bir otomatik çekilir. Fiyat mağazada varsa gösterilir.'
            .($last ? ' Son eşitleme: '.Carbon::parse($last)->timezone('Europe/Istanbul')->format('d.m.Y H:i').'.' : '');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync')->label('Mağazadan şimdi çek')->icon(Heroicon::OutlinedArrowPath)
                ->action(function (StoreSync $sync) {
                    try {
                        $r = $sync->run();
                        Notification::make()->success()->title('Ürünler güncellendi')
                            ->body("Yeni: {$r['created']} · Güncellenen: {$r['updated']} · Kaldırılan: {$r['removed']}")->send();
                    } catch (\Throwable $e) {
                        Notification::make()->danger()->title('Mağazaya ulaşılamadı')->body($e->getMessage())->send();
                    }
                }),
        ];
    }
}
