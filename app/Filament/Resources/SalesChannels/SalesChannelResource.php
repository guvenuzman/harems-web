<?php

namespace App\Filament\Resources\SalesChannels;

use App\Filament\Resources\SalesChannels\Pages\ManageSalesChannels;
use App\Filament\Support\Translatable;
use App\Models\SalesChannel;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class SalesChannelResource extends Resource
{
    protected static ?string $model = SalesChannel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $modelLabel = 'Satış kanalı';

    protected static ?string $pluralModelLabel = 'Satış kanalları';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?int $navigationSort = 8;

    /** Bu bölüm yalnızca harems sitesinde kullanılır. */
    public static function canAccess(): bool
    {
        return config('site.brand') === 'harems';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('name')->label('Ad')->required(),
                TextInput::make('url')->label('Mağaza bağlantısı')->url(),
                FileUpload::make('logo')->label('Logo')->disk('uploads')->directory('channels')->image()->imageEditor()->maxSize(4096)
                    ->helperText('Yeni logo yüklenebilir. Kayıtlı logo yoksa sitede kanal adına göre varsayılan logo kullanılır.'),
                Toggle::make('is_active')->label('Yayında')->default(true),
                TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')->reorderable('sort')
            ->columns([
                ImageColumn::make('logo')->disk('uploads')->label(''),
                TextColumn::make('name')->label('Kanal'),
                TextColumn::make('url')->label('Bağlantı')->limit(40),
                ToggleColumn::make('is_active')->label('Yayında'),
            ])
            ->filters([

            ])
            ->recordActions([
                EditAction::make()->modalWidth('5xl'),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSalesChannels::route('/'),
        ];
    }
}
