<?php

namespace App\Filament\Resources;

use App\Filament\Support\Workflow;
use App\Models\Dataset;
use App\Models\Organization;
use App\Models\Sector;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class DatasetResource extends Resource
{
    protected static ?string $model = Dataset::class;

    protected static ?string $slug = 'dataset';

    protected static ?string $modelLabel = 'Dataset';

    protected static ?string $pluralModelLabel = 'Dataset';

    protected static string|UnitEnum|null $navigationGroup = 'Data';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getEloquentQuery(): Builder
    {
        $q = parent::getEloquentQuery();
        $org = auth()->user()?->scopedOrganizationId();

        return $org ? $q->where('organization_id', $org) : $q;
    }

    public static function getNavigationBadge(): ?string
    {
        $n = static::getEloquentQuery()->where('status', 'review')->count();

        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Menunggu verifikasi';
    }

    public static function form(Schema $schema): Schema
    {
        $user = auth()->user();

        return $schema->columns(1)->components([
            Tabs::make()->persistTabInQueryString()->tabs([
                Tab::make('Identitas')->icon('heroicon-o-identification')->columns(3)->schema([
                    Section::make()->columnSpan(['lg' => 2])->columns(2)->schema([
                        TextInput::make('title')->label('Judul dataset')->required()->maxLength(255)->columnSpanFull(),
                        Select::make('organization_id')->label('Produsen data')->options(Organization::active()->orderBy('name')->pluck('name', 'id'))
                            ->searchable()->required()->default($user?->organization_id)->disabled(fn () => $user?->scopedOrganizationId() !== null)->dehydrated(),
                        Select::make('sector_id')->label('Kategori sektoral')->options(Sector::orderBy('sort')->pluck('name', 'id'))->required()->native(false),
                        TextInput::make('code')->label('Kode dataset')->placeholder('mis. DINKES/021')->maxLength(40),
                        Select::make('frequency')->label('Frekuensi')->options(Dataset::FREQUENCIES)->default('tahunan')->required()->native(false),
                        TextInput::make('unit')->label('Satuan')->placeholder('Jiwa, %, Unit, Ton…')->maxLength(40),
                        TextInput::make('dimension')->label('Label rincian')->placeholder('Kecamatan, Jenis Kelamin…')->default('Kecamatan')->maxLength(60),
                        Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
                        Textarea::make('methodology')->label('Metodologi / cara pengumpulan')->rows(2)->columnSpanFull(),
                    ]),
                    Section::make('Klasifikasi')->columnSpan(['lg' => 1])->schema([
                        Select::make('nature')->label('Sifat data')->options(Dataset::NATURES)->default('non_prioritas')->required()->native(false)
                            ->helperText('Data prioritas ditetapkan Forum Satu Data.'),
                        Toggle::make('is_sdgs')->label('Indikator SDGs'),
                        Toggle::make('is_spm')->label('Standar Pelayanan Minimal'),
                        Toggle::make('is_available')->label('Data tersedia')->default(true)->helperText('Matikan bila data prioritas belum dihimpun.'),
                        Select::make('chart')->label('Jenis grafik')->options(Dataset::CHARTS)->default('bar')->native(false),
                        TextInput::make('tags')->label('Kata kunci')->placeholder('pisahkan dengan koma'),
                        TextInput::make('source')->label('Sumber'),
                        TextInput::make('license')->label('Lisensi')->default('CC BY 4.0'),
                        Select::make('status')->label('Status')->options(Dataset::STATUSES)->default($user?->isWalidata() ? 'published' : 'draft')->native(false)
                            ->visible(fn () => $user?->isWalidata())->required(),
                        Textarea::make('review_note')->label('Catatan verifikator')->rows(2)->disabled()->visible(fn ($record) => filled($record?->review_note)),
                    ]),
                ]),
                Tab::make('Nilai data')->icon('heroicon-o-table-cells')->badge(fn ($record) => $record?->values()->count())->schema([
                    Repeater::make('values')->relationship()->hiddenLabel()->orderColumn('sort')->reorderable()
                        ->table([
                            TableColumn::make('Tahun')->width('120px'),
                            TableColumn::make('Rincian'),
                            TableColumn::make('Nilai')->width('220px'),
                        ])
                        ->schema([
                            TextInput::make('year')->numeric()->minValue(1990)->maxValue(2100)->required()->default((int) date('Y') - 1),
                            TextInput::make('label')->required()->default('Kabupaten Pangkajene dan Kepulauan'),
                            TextInput::make('value')->numeric(),
                        ])
                        ->addActionLabel('Tambah baris')->defaultItems(0)->collapsible(false)
                        ->helperText('Satu baris = satu nilai untuk satu tahun dan satu rincian. Untuk data banyak, gunakan tombol "Impor CSV" di halaman ubah.'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable(['title', 'code'])->sortable()->weight('semibold')->wrap()
                    ->description(fn (Dataset $r) => $r->code.' · '.$r->organization?->short),
                TextColumn::make('sector.code')->label('Sektor')->badge()->color('gray')->tooltip(fn (Dataset $r) => $r->sector?->name),
                TextColumn::make('nature')->label('Sifat')->badge()->formatStateUsing(fn ($state) => $state === 'prioritas' ? 'Prioritas' : 'Non prioritas')
                    ->color(fn ($state) => $state === 'prioritas' ? 'danger' : 'gray'),
                IconColumn::make('is_available')->label('Tersedia')->boolean(),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => Dataset::STATUSES[$state] ?? $state)->color(fn ($state) => Workflow::statusColor($state)),
                TextColumn::make('views')->label('Dilihat')->numeric(thousandsSeparator: '.')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('downloads')->label('Diunduh')->numeric(thousandsSeparator: '.')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->label('Diperbarui')->since()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(Dataset::STATUSES),
                SelectFilter::make('sector_id')->label('Kategori sektoral')->relationship('sector', 'name'),
                SelectFilter::make('organization_id')->label('Produsen data')->relationship('organization', 'name')->searchable()->preload()
                    ->visible(fn () => auth()->user()->scopedOrganizationId() === null),
                SelectFilter::make('nature')->label('Sifat')->options(Dataset::NATURES),
                TernaryFilter::make('is_available')->label('Ketersediaan'),
            ])
            ->recordActions([
                Action::make('lihat')->label('Lihat')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                    ->url(fn (Dataset $r) => route('dataset.show', $r->slug), shouldOpenInNewTab: true)->visible(fn (Dataset $r) => $r->status === 'published'),
                EditAction::make(),
                ActionGroup::make([Workflow::submit(), Workflow::approve(), Workflow::reject(), DeleteAction::make()]),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => DatasetResource\Pages\ListDatasets::route('/'),
            'create' => DatasetResource\Pages\CreateDataset::route('/create'),
            'edit' => DatasetResource\Pages\EditDataset::route('/{record}/edit'),
        ];
    }
}
