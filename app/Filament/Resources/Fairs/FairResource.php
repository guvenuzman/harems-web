<?php

namespace App\Filament\Resources\Fairs;

use App\Filament\Resources\Fairs\Pages\ManageFairs;
use App\Filament\Support\Translatable;
use App\Models\Fair;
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

class FairResource extends Resource
{
    protected static ?string $model = Fair::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $modelLabel = 'Fuar / haber';

    protected static ?string $pluralModelLabel = 'Fuarlar ve haberler';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                DatePicker::make('date')->label('Tarih'),
                TextInput::make('location')->label('Yer'),
                FileUpload::make('images')->label('Fotoğraflar')->disk('uploads')->directory('fairs')->image()->multiple()->reorderable()->maxFiles(12)->columnSpanFull(),
                Toggle::make('is_active')->label('Yayında')->default(true),
                TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            ]),
            Translatable::tabs(fn (string $l) => [
                TextInput::make("title.$l")->label('Başlık')->required(Translatable::required($l)),
                RichEditor::make("body.$l")->label('Açıklama'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('date', 'desc')
            ->columns([
                TextColumn::make('title.tr')->label('Başlık'),
                TextColumn::make('date')->label('Tarih')->date('d.m.Y')->sortable(),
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
            'index' => ManageFairs::route('/'),
        ];
    }
}
