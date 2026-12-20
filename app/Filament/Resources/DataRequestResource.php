<?php

namespace App\Filament\Resources;

use App\Models\DataRequest;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class DataRequestResource extends Resource
{
    protected static ?string $model = DataRequest::class;

    protected static ?string $slug = 'permintaan-data';

    protected static ?string $modelLabel = 'Permintaan data';

    protected static ?string $pluralModelLabel = 'Permintaan data';

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'ticket';

    public static function getNavigationBadge(): ?string
    {
        $n = DataRequest::where('status', 'baru')->count();

        return $n ? (string) $n : null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('ticket')->label('Tiket')->disabled(),
            Select::make('status')->options(DataRequest::STATUSES)->required()->native(false),
            TextInput::make('name')->label('Nama')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('institution')->label('Instansi')->disabled(),
            TextInput::make('profession')->label('Pekerjaan')->disabled(),
            TextInput::make('data_title')->label('Data yang diminta')->disabled()->columnSpanFull(),
            Textarea::make('purpose')->label('Tujuan')->disabled()->rows(2)->columnSpanFull(),
            Select::make('organization_id')->label('Diteruskan ke produsen')->relationship('organization', 'name')->searchable()->preload(),
            FileUpload::make('response_file')->label('Lampiran data')->disk('public')->directory('permintaan'),
            Textarea::make('response')->label('Tanggapan')->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket')->label('Tiket')->fontFamily('mono')->copyable()->searchable(),
                TextColumn::make('data_title')->label('Data diminta')->wrap()->weight('semibold')->searchable()->description(fn ($record) => $record->name.' · '.$record->profession),
                TextColumn::make('organization.short')->label('Produsen')->badge()->color('gray'),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => DataRequest::STATUSES[$state] ?? $state)
                    ->color(fn ($state) => ['baru' => 'info', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'danger'][$state] ?? 'gray'),
                TextColumn::make('created_at')->label('Masuk')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([SelectFilter::make('status')->options(DataRequest::STATUSES)])
            ->recordActions([EditAction::make()->label('Tanggapi')->mutateDataUsing(fn (array $data) => $data + (in_array($data['status'] ?? null, ['selesai', 'ditolak'], true) ? ['responded_at' => now()] : [])), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => DataRequestResource\Pages\ManageDataRequest::route('/')];
    }
}
