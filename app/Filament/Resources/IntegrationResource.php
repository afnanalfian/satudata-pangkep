<?php

namespace App\Filament\Resources;

use App\Models\Integration;
use App\Support\IntegrationSync;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class IntegrationResource extends Resource
{
    protected static ?string $model = Integration::class;

    protected static ?string $slug = 'integrasi';

    protected static ?string $modelLabel = 'Integrasi data';

    protected static ?string $pluralModelLabel = 'Integrasi data';

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Judul data')->required()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ? null : $set('slug', Str::slug((string) $state))),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('system')->label('Kode aplikasi')->required()->placeholder('SIMPUS'),
            TextInput::make('system_name')->label('Nama aplikasi')->required(),
            TextInput::make('owner')->label('Pengelola')->required(),
            Select::make('status')->options(Integration::STATUSES)->default('aktif')->native(false),
            TextInput::make('icon')->label('Ikon')->default('heroicon-o-arrows-right-left'),
            ColorPicker::make('color')->label('Warna')->default('#2f4bff'),
            TextInput::make('refresh')->label('Jadwal pembaruan')->default('harian'),
            TextInput::make('api_url')->label('URL API sumber')->url()->helperText('Bila diisi, `php artisan satudata:sync` menarik data otomatis. Respons JSON harus berisi kunci stats/chart/table/share.')->columnSpanFull(),
            Textarea::make('description')->label('Keterangan')->rows(2)->columnSpanFull(),
            CodeEditor::make('payload')->label('Data tampilan (JSON)')->language(Language::Json)->columnSpanFull()
                ->formatStateUsing(fn ($state) => is_array($state) ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : $state)
                ->dehydrateStateUsing(fn ($state) => is_string($state) ? json_decode($state, true) : $state)
                ->rule('json')
                ->helperText('Format: {"stats": [["Label", nilai, "satuan"]], "chart": {"type": "bar", "title": "", "labels": [], "series": [{"name": "", "data": []}]}, "table": {"head": [], "rows": [[]]}, "share": [["Label", nilai]]}'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ColorColumn::make('color')->label(''),
                TextColumn::make('title')->label('Judul')->searchable()->weight('semibold')->description(fn ($record) => $record->system.' · '.$record->owner),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => Integration::STATUSES[$state] ?? $state)
                    ->color(fn ($state) => ['aktif' => 'success', 'pemeliharaan' => 'warning'][$state] ?? 'gray'),
                TextColumn::make('synced_at')->label('Sinkron terakhir')->since(),
            ])
            ->reorderable('sort')->defaultSort('sort')
            ->recordActions([
                Action::make('sync')->label('Sinkronkan')->icon('heroicon-o-arrow-path')->color('gray')->visible(fn ($record) => filled($record->api_url))
                    ->action(function ($record) {
                        $ok = IntegrationSync::run($record);
                        Notification::make()->{$ok ? 'success' : 'danger'}()->title($ok ? 'Data diperbarui' : 'Gagal menarik data dari API')->send();
                    }),
                EditAction::make()->slideOver(), DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => IntegrationResource\Pages\ManageIntegration::route('/')];
    }
}
