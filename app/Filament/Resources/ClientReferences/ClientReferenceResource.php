<?php

namespace App\Filament\Resources\ClientReferences;

use App\Filament\Resources\ClientReferences\Pages\ManageClientReferences;
use App\Filament\Support\Translatable;
use App\Models\ClientReference;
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

class ClientReferenceResource extends Resource
{
    protected static ?string $model = ClientReference::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $modelLabel = 'Referans';

    protected static ?string $pluralModelLabel = 'Referanslar';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?int $navigationSort = 6;

    /** Bu bölüm yalnızca harot sitesinde kullanılır. */
    public static function canAccess(): bool
    {
        return config('site.brand') === 'harot';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('name')->label('Marka adı')->required(),
                TextInput::make('url')->label('Web sitesi')->url(),
                FileUpload::make('logo')->label('Logo')->disk('uploads')->directory('references')->image()->imageEditor()->maxSize(4096),
                Toggle::make('is_active')->label('Yayında')->default(false)->helperText('Referanslar sayfası en az bir referans yayındayken görünür.'),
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
                TextColumn::make('name')->label('Marka'),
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
            'index' => ManageClientReferences::route('/'),
        ];
    }
}
