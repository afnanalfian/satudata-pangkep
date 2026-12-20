<?php

namespace App\Filament\Resources;

use App\Models\Organization;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class OrganizationResource extends Resource
{
    protected static ?string $model = Organization::class;

    protected static ?string $slug = 'produsen-data';

    protected static ?string $modelLabel = 'Produsen data';

    protected static ?string $pluralModelLabel = 'Produsen data';

    protected static string|UnitEnum|null $navigationGroup = 'Master';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nama perangkat daerah')->required()->columnSpanFull()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ? null : $set('slug', Str::slug((string) $state))),
            TextInput::make('short')->label('Singkatan')->required()->maxLength(40),
            TextInput::make('slug')->label('Slug (URL)')->required()->unique(ignoreRecord: true),
            Select::make('type')->label('Jenis')->options(Organization::TYPES)->required()->default('dinas')->native(false),
            TextInput::make('head_name')->label('Nama kepala'),
            TextInput::make('email')->email(),
            TextInput::make('phone')->label('Telepon'),
            TextInput::make('website')->url(),
            TextInput::make('address')->label('Alamat')->columnSpanFull(),
            Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('short')->label('Singkatan')->searchable()->badge()->color('gray'),
                TextColumn::make('name')->label('Nama')->searchable()->wrap()->weight('semibold'),
                TextColumn::make('type')->label('Jenis')->formatStateUsing(fn ($state) => Organization::TYPES[$state] ?? $state),
                TextColumn::make('datasets_count')->label('Dataset')->counts('datasets')->sortable(),
                TextColumn::make('users_count')->label('Operator')->counts('users'),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->filters([SelectFilter::make('type')->label('Jenis')->options(Organization::TYPES)])
            ->defaultSort('name')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => OrganizationResource\Pages\ManageOrganization::route('/')];
    }
}
