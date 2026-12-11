<?php

namespace App\Filament\Resources\ProductGroups;

use App\Filament\Resources\ProductGroups\Pages\ManageProductGroups;
use App\Filament\Support\Translatable;
use App\Models\ProductGroup;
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

class ProductGroupResource extends Resource
{
    protected static ?string $model = ProductGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $modelLabel = 'Koleksiyon';

    protected static ?string $pluralModelLabel = 'Koleksiyonlar';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('slug')->label('Bağlantı adı')->helperText('Örn. sabunlar')->required()->unique(ignoreRecord: true)->alphaDash(),
                TextInput::make('woo_category')->label('Mağaza kategorileri')
                    ->helperText('haremsstore.com kategori kısa adları, virgülle. Bu kategorilerdeki ürünler koleksiyonda listelenir.'),
                FileUpload::make('image')->label('Görsel')->disk('uploads')->directory('product-groups')->image()->imageEditor()->maxSize(4096),
                Toggle::make('is_active')->label('Yayında')->default(true),
                TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            ]),
            Translatable::tabs(fn (string $l) => [
                TextInput::make("name.$l")->label('Ad')->required(Translatable::required($l)),
                Textarea::make("summary.$l")->label('Kısa açıklama')->rows(2),
                RichEditor::make("body.$l")->label('Detay sayfası içeriği'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')->reorderable('sort')
            ->columns([
                ImageColumn::make('image')->disk('uploads')->label(''),
                TextColumn::make('name.tr')->label('Ad')->searchable(),
                TextColumn::make('woo_category')->label('Mağaza kategorileri'),
                TextColumn::make('products_count')->label('Ürün')->state(fn (ProductGroup $r) => \App\Models\Product::inCollection($r)->where('is_hidden', false)->count()),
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
            'index' => ManageProductGroups::route('/'),
        ];
    }
}
