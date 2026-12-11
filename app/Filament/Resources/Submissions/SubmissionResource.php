<?php

namespace App\Filament\Resources\Submissions;

use App\Filament\Resources\Submissions\Pages\ManageSubmissions;
use App\Filament\Support\Translatable;
use App\Models\Submission;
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

class SubmissionResource extends Resource
{
    protected static ?string $model = Submission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?string $modelLabel = 'Başvuru';

    protected static ?string $pluralModelLabel = 'Başvurular';

    protected static string|UnitEnum|null $navigationGroup = 'Başvurular';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $n = Submission::where('status', 'new')->count();

        return $n ? (string) $n : null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Başvuru')->columns(2)->schema([
                Select::make('type')->label('Tür')->options(Submission::TYPES)->disabled(),
                Select::make('status')->label('Durum')->options(Submission::STATUSES)->required(),
                TextInput::make('name')->label('Ad soyad')->disabled(),
                TextInput::make('company')->label('Firma')->disabled(),
                TextInput::make('email')->label('E-posta')->disabled(),
                TextInput::make('phone')->label('Telefon')->disabled(),
                TextInput::make('country')->label('Ülke')->disabled(),
                TextInput::make('city')->label('Şehir')->disabled(),
                Textarea::make('message')->label('Mesaj')->disabled()->columnSpanFull(),
                \Filament\Forms\Components\KeyValue::make('data')->label('Form alanları')->disabled()->columnSpanFull(),
                Textarea::make('notes')->label('İç notlar')->rows(3)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('type')->label('Tür')->formatStateUsing(fn ($state) => Submission::TYPES[$state] ?? $state)->badge(),
                TextColumn::make('name')->label('Ad')->searchable(),
                TextColumn::make('company')->label('Firma')->searchable(),
                TextColumn::make('email')->label('E-posta')->copyable(),
                TextColumn::make('country')->label('Ülke'),
                TextColumn::make('status')->label('Durum')->formatStateUsing(fn ($state) => Submission::STATUSES[$state] ?? $state)->badge()
                    ->color(fn ($state) => match ($state) { 'new' => 'warning', 'approved' => 'success', 'rejected' => 'danger', default => 'gray' }),
            ])
            ->filters([
                SelectFilter::make('type')->label('Tür')->options(Submission::TYPES),
                SelectFilter::make('status')->label('Durum')->options(Submission::STATUSES),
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
            'index' => ManageSubmissions::route('/'),
        ];
    }
}
