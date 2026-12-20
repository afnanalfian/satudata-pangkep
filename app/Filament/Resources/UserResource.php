<?php

namespace App\Filament\Resources;

use App\Models\Organization;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'pengguna';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    protected static ?string $navigationLabel = 'Pengguna & Peran';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Data pegawai')->columns(2)->columnSpan(['lg' => 2])->schema([
                TextInput::make('name')->label('Nama lengkap')->required()->maxLength(255),
                TextInput::make('email')->email()->required()->unique(ignoreRecord: true),
                TextInput::make('nip_nipppk')->label('NIP / NIPPPK')->maxLength(50)->unique(ignoreRecord: true),
                TextInput::make('jabatan')->label('Jabatan')->maxLength(255),
                TextInput::make('nomor_telepon')->label('Nomor telepon / WA')->tel()->maxLength(20),
                TextInput::make('password')->label('Kata sandi')->password()->revealable()
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->minLength(8)
                    ->helperText(fn (string $operation) => $operation === 'edit' ? 'Kosongkan bila tidak diganti.' : 'Minimal 8 karakter.'),
            ]),
            Section::make('Peran & akses')->columnSpan(['lg' => 1])->schema([
                Select::make('role')->label('Peran')->options(User::ROLES)->required()->default('produsen')->live()->native(false)
                    ->helperText(fn (Get $get) => match ($get('role')) {
                        'super_admin' => 'Akses penuh: semua data, konten, pengguna, pengaturan.',
                        'walidata' => 'Mengelola & memverifikasi semua data, master, konten, dan permintaan data.',
                        'pembina' => 'Membaca semua data dan memverifikasi (menerbitkan/mengembalikan) dataset & metadata.',
                        'produsen' => 'Mengisi dataset & metadata milik perangkat daerahnya, lalu mengajukan verifikasi.',
                        'pimpinan' => 'Melihat seluruh data & dasbor (hanya baca).',
                        default => null,
                    }),
                Select::make('organization_id')->label('Perangkat daerah')->options(Organization::orderBy('name')->pluck('name', 'id'))
                    ->searchable()->visible(fn (Get $get) => in_array($get('role'), ['produsen', 'walidata'], true))->required(fn (Get $get) => $get('role') === 'produsen'),
                Toggle::make('is_active')->label('Akun aktif')->default(true)->helperText('Akun nonaktif tidak bisa masuk.'),
                FileUpload::make('avatar')->label('Foto')->image()->avatar()->disk('public')->directory('avatar'),
            ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make()->columnSpan(1)->schema([
                ImageEntry::make('avatar')->hiddenLabel()->disk('public')->circular()->imageHeight(120)
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?background=2f4bff&color=fff&name='.urlencode($record->name)),
                TextEntry::make('name')->hiddenLabel()->weight('bold')->size('lg'),
                TextEntry::make('role_label')->hiddenLabel()->badge(),
            ]),
            Section::make('Detail')->columns(2)->columnSpan(2)->schema([
                TextEntry::make('email')->copyable(),
                TextEntry::make('nip_nipppk')->label('NIP / NIPPPK')->placeholder('-'),
                TextEntry::make('jabatan')->placeholder('-'),
                TextEntry::make('nomor_telepon')->label('Telepon')->placeholder('-'),
                TextEntry::make('organization.name')->label('Perangkat daerah')->placeholder('Semua'),
                TextEntry::make('is_active')->label('Status akun')->badge()->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif')->color(fn ($state) => $state ? 'success' : 'danger'),
                TextEntry::make('last_login_at')->label('Login terakhir')->dateTime('d M Y H:i')->placeholder('Belum pernah'),
                TextEntry::make('app_authentication_secret')->label('Autentikasi dua langkah')->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Belum aktif')->placeholder('Belum aktif'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')->label('')->disk('public')->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?background=2f4bff&color=fff&name='.urlencode($record->name)),
                TextColumn::make('name')->label('Nama')->searchable(['name', 'email', 'nip_nipppk'])->sortable()->weight('semibold')->description(fn ($record) => $record->email),
                TextColumn::make('role')->label('Peran')->badge()->formatStateUsing(fn ($state) => User::ROLES[$state] ?? $state)
                    ->color(fn ($state) => ['super_admin' => 'danger', 'walidata' => 'primary', 'pimpinan' => 'warning', 'pembina' => 'info', 'produsen' => 'success'][$state] ?? 'gray'),
                TextColumn::make('organization.short')->label('OPD')->placeholder('-'),
                TextColumn::make('jabatan')->toggleable(),
                ToggleColumn::make('is_active')->label('Aktif')->disabled(fn ($record) => $record->id === auth()->id()),
                TextColumn::make('last_login_at')->label('Login terakhir')->since()->sortable()->placeholder('Belum pernah'),
            ])
            ->filters([
                SelectFilter::make('role')->label('Peran')->options(User::ROLES),
                SelectFilter::make('organization_id')->label('Perangkat daerah')->relationship('organization', 'name')->searchable()->preload(),
                TernaryFilter::make('is_active')->label('Status akun'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('reset2fa')->label('Reset 2FA')->icon('heroicon-o-shield-exclamation')->color('warning')->requiresConfirmation()
                    ->visible(fn ($record) => filled($record->app_authentication_secret))
                    ->action(fn ($record) => $record->forceFill(['app_authentication_secret' => null, 'app_authentication_recovery_codes' => null])->save()),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => UserResource\Pages\ListUsers::route('/'),
            'create' => UserResource\Pages\CreateUser::route('/create'),
            'view' => UserResource\Pages\ViewUser::route('/{record}'),
            'edit' => UserResource\Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
