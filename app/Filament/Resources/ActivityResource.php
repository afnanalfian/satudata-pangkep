<?php

namespace App\Filament\Resources;

use App\Filament\Support\Workflow;
use App\Models\Activity;
use App\Models\Dataset;
use App\Models\Organization;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $slug = 'metadata';

    protected static ?string $modelLabel = 'Metadata kegiatan';

    protected static ?string $pluralModelLabel = 'Metadata kegiatan';

    protected static ?string $navigationLabel = 'Metadata statistik';

    protected static string|UnitEnum|null $navigationGroup = 'Data';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-magnifying-glass';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getEloquentQuery(): Builder
    {
        $q = parent::getEloquentQuery();
        $org = auth()->user()?->scopedOrganizationId();

        return $org ? $q->where('organization_id', $org) : $q;
    }

    public static function form(Schema $schema): Schema
    {
        $user = auth()->user();
        $conceptHelp = 'Satu konsep per baris.';

        return $schema->columns(1)->components([
            Tabs::make()->tabs([
                Tab::make('Kegiatan')->icon('heroicon-o-clipboard-document-list')->columns(2)->schema([
                    TextInput::make('title')->label('Judul kegiatan')->required()->maxLength(255)->columnSpanFull(),
                    Select::make('organization_id')->label('Instansi penyelenggara')->options(Organization::active()->orderBy('name')->pluck('name', 'id'))
                        ->searchable()->required()->default($user?->organization_id)->disabled(fn () => $user?->scopedOrganizationId() !== null)->dehydrated(),
                    TextInput::make('year')->label('Tahun')->numeric()->required()->default((int) date('Y')),
                    Select::make('stat_type')->label('Jenis statistik')->options(Activity::STAT_TYPES)->default('sektoral')->required()->native(false),
                    Select::make('method')->label('Cara pengumpulan data')->options(Activity::METHODS)->default('kompilasi')->required()->native(false),
                    TextInput::make('sector_label')->label('Sektor kegiatan'),
                    TextInput::make('pic')->label('Penanggung jawab'),
                    Select::make('frequency')->label('Frekuensi')->options(Dataset::FREQUENCIES)->default('tahunan')->native(false),
                    TextInput::make('coverage')->label('Cakupan wilayah')->default('Kabupaten Pangkajene dan Kepulauan'),
                    TextInput::make('romantik_code')->label('Nomor rekomendasi BPS (Romantik)')->helperText('Wajib untuk kegiatan survei.'),
                    Select::make('status')->options(Dataset::STATUSES)->default($user?->isWalidata() ? 'published' : 'draft')->native(false)
                        ->visible(fn () => $user?->isWalidata()),
                    Textarea::make('background')->label('Latar belakang')->rows(3)->columnSpanFull(),
                    Textarea::make('purpose')->label('Tujuan')->rows(2)->columnSpanFull(),
                ]),
                Tab::make('Variabel')->icon('heroicon-o-variable')->badge(fn ($record) => $record?->variables()->count())->schema([
                    Repeater::make('variables')->relationship()->hiddenLabel()->columns(4)->collapsible()->itemLabel(fn (array $state) => $state['name'] ?? null)
                        ->addActionLabel('Tambah variabel')->defaultItems(0)->schema([
                            TextInput::make('name')->label('Nama variabel')->required()->columnSpan(2),
                            TextInput::make('measure')->label('Ukuran'),
                            TextInput::make('unit')->label('Satuan'),
                            Textarea::make('definition')->label('Definisi')->rows(2)->columnSpan(2),
                            Textarea::make('concept')->label('Konsep')->rows(2)->helperText($conceptHelp)->columnSpan(2),
                        ]),
                ]),
                Tab::make('Indikator')->icon('heroicon-o-presentation-chart-bar')->badge(fn ($record) => $record?->indicators()->count())->schema([
                    Repeater::make('indicators')->relationship()->hiddenLabel()->columns(4)->collapsible()->itemLabel(fn (array $state) => $state['name'] ?? null)
                        ->addActionLabel('Tambah indikator')->defaultItems(0)->schema([
                            TextInput::make('name')->label('Nama indikator')->required()->columnSpan(2),
                            TextInput::make('measure')->label('Ukuran'),
                            TextInput::make('unit')->label('Satuan'),
                            Textarea::make('definition')->label('Definisi')->rows(2)->columnSpan(2),
                            TextInput::make('formula')->label('Rumus')->columnSpan(2),
                            Textarea::make('interpretation')->label('Interpretasi')->rows(2)->columnSpanFull(),
                        ]),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Kegiatan')->searchable()->wrap()->weight('semibold')->description(fn (Activity $r) => $r->organization?->short.' · '.$r->method_label),
                TextColumn::make('year')->label('Tahun')->sortable(),
                TextColumn::make('variables_count')->label('Variabel')->counts('variables')->badge()->color('warning'),
                TextColumn::make('indicators_count')->label('Indikator')->counts('indicators')->badge()->color('info'),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => Dataset::STATUSES[$state] ?? $state)->color(fn ($state) => Workflow::statusColor($state)),
                TextColumn::make('updated_at')->label('Diperbarui')->since()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('year')->label('Tahun')->options(fn () => Activity::distinct()->orderByDesc('year')->pluck('year', 'year')),
                SelectFilter::make('method')->label('Cara pengumpulan')->options(Activity::METHODS),
                SelectFilter::make('status')->options(Dataset::STATUSES),
            ])
            ->recordActions([EditAction::make(), ActionGroup::make([Workflow::submit(), Workflow::approve(), Workflow::reject(), DeleteAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ActivityResource\Pages\ListActivities::route('/'),
            'create' => ActivityResource\Pages\CreateActivity::route('/create'),
            'edit' => ActivityResource\Pages\EditActivity::route('/{record}/edit'),
        ];
    }
}
