<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\ManageProducts;
use App\Filament\Support\Translatable;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

/** Mağazadan gelen ürünler. Ad, görsel ve bağlantı mağazadan gelir; burada vitrin seçimi ve çeviri yapılır. */
class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $modelLabel = 'Ürün';

    protected static ?string $pluralModelLabel = 'Ürünler (mağazadan)';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return config('site.brand') === 'harems';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(3)->schema([
                Toggle::make('is_featured')->label('Ana sayfada öne çıkar'),
                Toggle::make('is_hidden')->label('Sitede gizle'),
                TextInput::make('sort')->label('Sıra')->numeric(),
            ]),
            Translatable::tabs(fn (string $l) => [
                TextInput::make("name.$l")->label('Ürün adı')
                    ->disabled($l === 'tr')->dehydrated($l !== 'tr')
                    ->helperText($l === 'tr' ? 'Türkçe ad mağazadan gelir, her eşitlemede güncellenir.' : 'Boş bırakılırsa Türkçe ad gösterilir.'),
                Textarea::make("short_description.$l")->label('Kısa açıklama')->rows(2)
                    ->disabled($l === 'tr')->dehydrated($l !== 'tr'),
            ], 'Çeviriler'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')->reorderable('sort')
            ->columns([
                ImageColumn::make('image')->label('')->square(),
                TextColumn::make('name.tr')->label('Ürün')->searchable()->wrap()
                    ->url(fn (Product $r) => $r->permalink, true),
                TextColumn::make('categories')->label('Kategori')->state(fn (Product $r) => $r->categoryName()),
                ToggleColumn::make('is_featured')->label('Öne çıkan'),
                ToggleColumn::make('is_hidden')->label('Gizli'),
                TextColumn::make('synced_at')->label('Son eşitleme')->since()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_featured')->label('Öne çıkan'),
                TernaryFilter::make('is_hidden')->label('Gizli'),
            ])
            ->recordActions([
                EditAction::make()->label('Çeviri / ayar')->modalWidth('3xl'),
                Action::make('open')->label('Mağazada aç')->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Product $r) => $r->permalink, true),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('feature')->label('Öne çıkar')->icon(Heroicon::OutlinedStar)
                        ->action(fn (Collection $records) => $records->each->update(['is_featured' => true])),
                    BulkAction::make('unfeature')->label('Öne çıkandan kaldır')
                        ->action(fn (Collection $records) => $records->each->update(['is_featured' => false])),
                ]),
            ])
            ->emptyStateHeading('Henüz ürün yok')
            ->emptyStateDescription('Sağ üstteki "Mağazadan şimdi çek" ile haremsstore.com ürünlerini getirin.');
    }

    public static function getPages(): array
    {
        return ['index' => ManageProducts::route('/')];
    }
}
