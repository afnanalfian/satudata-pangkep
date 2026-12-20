<?php

namespace App\Filament\Resources;

use App\Models\Publication;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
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
use UnitEnum;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static ?string $slug = 'diseminasi';

    protected static ?string $modelLabel = 'Publikasi';

    protected static ?string $pluralModelLabel = 'Diseminasi';

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('type')->label('Jenis')->options(Publication::TYPES)->required()->default('dokumen')->live()->native(false),
            TextInput::make('title')->label('Judul')->required()->columnSpanFull(),
            TextInput::make('subtitle')->label('Subjudul sampul'),
            Select::make('sector_id')->label('Kategori sektoral')->relationship('sector', 'name'),
            Select::make('organization_id')->label('Produsen data')->relationship('organization', 'name')->searchable()->preload(),
            Select::make('cover_style')->label('Gaya sampul otomatis')->options(Publication::COVER_STYLES)->default('grid')->native(false),
            FileUpload::make('cover')->label('Gambar sampul (opsional)')->image()->disk('public')->directory('publikasi')->helperText('Kosongkan untuk sampul otomatis berwarna sektor.'),
            FileUpload::make('file')->label('Berkas dokumen (PDF)')->disk('public')->directory('publikasi/berkas')->acceptedFileTypes(['application/pdf'])->maxSize(20480)
                ->visible(fn ($get) => $get('type') === 'dokumen'),
            TextInput::make('youtube_id')->label('ID video YouTube')->placeholder('mis. dQw4w9WgXcQ')->visible(fn ($get) => $get('type') === 'video')
                ->dehydrateStateUsing(fn ($state) => $state ? (preg_match('~(?:v=|youtu\\.be/|embed/|shorts/)([\\w-]{11})~', $state, $m) ? $m[1] : $state) : null)
                ->helperText('Boleh tempel tautan YouTube lengkap.'),
            TextInput::make('pages')->label('Jumlah halaman')->numeric()->visible(fn ($get) => $get('type') === 'dokumen'),
            DateTimePicker::make('published_at')->label('Tanggal terbit')->default(now()),
            Toggle::make('is_published')->label('Tampilkan')->default(true),
            Toggle::make('is_featured')->label('Unggulan'),
            Textarea::make('excerpt')->label('Ringkasan')->rows(2)->columnSpanFull(),
            RichEditor::make('body')->label('Isi / analisis')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->wrap()->weight('semibold'),
                TextColumn::make('type')->label('Jenis')->badge()->formatStateUsing(fn ($state) => Publication::TYPES[$state] ?? $state),
                TextColumn::make('sector.code')->label('Sektor')->badge()->color('gray'),
                TextColumn::make('views')->label('Dilihat')->numeric(thousandsSeparator: '.')->sortable(),
                ToggleColumn::make('is_published')->label('Tampil'),
                TextColumn::make('published_at')->label('Terbit')->date('d M Y')->sortable(),
            ])
            ->filters([SelectFilter::make('type')->label('Jenis')->options(Publication::TYPES)])
            ->defaultSort('published_at', 'desc')
            ->recordActions([EditAction::make()->slideOver(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => PublicationResource\Pages\ManagePublication::route('/')];
    }
}
