<?php

namespace App\Filament\Resources\Certificates;

use App\Filament\Resources\Certificates\Pages\ManageCertificates;
use App\Filament\Support\Translatable;
use App\Models\Certificate;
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

class CertificateResource extends Resource
{
    protected static ?string $model = Certificate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;

    protected static ?string $modelLabel = 'Sertifika';

    protected static ?string $pluralModelLabel = 'Sertifikalar';

    protected static string|UnitEnum|null $navigationGroup = 'İçerik';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                FileUpload::make('image')->label('Belge görseli')->disk('uploads')->directory('certificates')->image()->imageEditor()->maxSize(4096)->required(),
                FileUpload::make('file')->label('PDF (isteğe bağlı)')->disk('uploads')->directory('certificates')->acceptedFileTypes(['application/pdf'])->maxSize(10240),
                DatePicker::make('valid_until')->label('Geçerlilik tarihi'),
                Toggle::make('is_active')->label('Yayında')->default(true),
                TextInput::make('sort')->label('Sıra')->numeric()->default(0),
            ]),
            Translatable::tabs(fn (string $l) => [
                TextInput::make("name.$l")->label('Belge adı')->required(Translatable::required($l)),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')->reorderable('sort')
            ->columns([
                ImageColumn::make('image')->disk('uploads')->label(''),
                TextColumn::make('name.tr')->label('Belge'),
                TextColumn::make('valid_until')->label('Geçerlilik')->date('d.m.Y'),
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
            'index' => ManageCertificates::route('/'),
        ];
    }
}
