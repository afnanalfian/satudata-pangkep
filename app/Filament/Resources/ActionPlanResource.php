<?php

namespace App\Filament\Resources;

use App\Models\ActionPlan;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ActionPlanResource extends Resource
{
    protected static ?string $model = ActionPlan::class;

    protected static ?string $slug = 'rencana-aksi';

    protected static ?string $modelLabel = 'Rencana aksi';

    protected static ?string $pluralModelLabel = 'Rencana aksi';

    protected static string|UnitEnum|null $navigationGroup = 'Tata Kelola';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'action';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('year')->label('Tahun')->numeric()->required()->default((int) date('Y')),
            TextInput::make('number')->label('Nomor urut')->numeric()->default(1),
            Textarea::make('problem')->label('Permasalahan')->required()->rows(2)->columnSpanFull(),
            Textarea::make('action')->label('Rencana aksi daerah')->required()->rows(2)->columnSpanFull(),
            TextInput::make('pic')->label('PD penanggung jawab')->required(),
            TextInput::make('timeline')->label('Target waktu pelaksanaan')->required(),
            Textarea::make('indicator')->label('Ukuran keberhasilan')->required()->rows(2),
            Textarea::make('target')->label('Target capaian')->required()->rows(2),
            TextInput::make('progress')->label('Progres (%)')->numeric()->minValue(0)->maxValue(100)->default(0)->suffix('%'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('year')->label('Tahun')->sortable(),
                TextColumn::make('number')->label('No'),
                TextColumn::make('action')->label('Rencana aksi')->wrap()->weight('semibold')->description(fn ($record) => $record->pic),
                TextColumn::make('timeline')->label('Waktu'),
                TextColumn::make('progress')->label('Progres')->suffix('%')->badge()->color(fn ($state) => $state >= 100 ? 'success' : ($state >= 50 ? 'info' : 'warning')),
            ])
            ->defaultSort('number')
            ->filters([SelectFilter::make('year')->label('Tahun')->options(fn () => ActionPlan::distinct()->orderByDesc('year')->pluck('year', 'year'))])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ActionPlanResource\Pages\ManageActionPlan::route('/')];
    }
}
