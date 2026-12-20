<?php

namespace App\Filament\Resources;

use App\Models\Sector;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class SectorResource extends Resource
{
    protected static ?string $model = Sector::class;

    protected static ?string $slug = 'kategori-sektoral';

    protected static ?string $modelLabel = 'Kategori sektoral';

    protected static ?string $pluralModelLabel = 'Kategori sektoral';

    protected static string|UnitEnum|null $navigationGroup = 'Master';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nama kategori')->required()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ? null : $set('slug', Str::slug((string) $state))),
            TextInput::make('code')->label('Kode (3 huruf)')->required()->maxLength(5)->unique(ignoreRecord: true),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            ColorPicker::make('color')->label('Warna')->required()->default('#2f4bff'),
            TextInput::make('icon')->label('Ikon')->default('heroicon-o-squares-2x2')->helperText('Nama ikon Heroicons, mis. heroicon-o-heart'),
            TextInput::make('sort')->label('Urutan')->numeric()->default(0),
            Textarea::make('description')->label('Deskripsi')->rows(2)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ColorColumn::make('color')->label(''),
                TextColumn::make('code')->label('Kode')->badge(),
                TextColumn::make('name')->label('Nama')->searchable()->weight('semibold'),
                TextColumn::make('datasets_count')->label('Dataset')->counts('datasets'),
            ])
            ->reorderable('sort')->defaultSort('sort')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => SectorResource\Pages\ManageSector::route('/')];
    }
}
