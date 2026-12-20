<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use UnitEnum;

class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?string $slug = 'pengaturan';

    public ?array $data = [];

    protected const KEYS = [
        'site_name', 'site_full', 'agency', 'agency_short', 'logo', 'hero_title', 'hero_subtitle', 'search_words',
        'address', 'email', 'phone', 'whatsapp', 'office_hours',
        'instagram', 'youtube', 'portal_url', 'ppid_url', 'sdi_url', 'bps_url',
        'bupati_nama', 'bupati_foto', 'wabup_nama', 'wabup_foto', 'pimpinan_periode', 'pimpinan_pesan',
    ];

    public function mount(): void
    {
        $values = Setting::whereIn('key', self::KEYS)->pluck('value', 'key')->all();
        foreach (Setting::PIMPINAN as $key => $default) {
            if (blank($values[$key] ?? null) && ! str_ends_with($key, '_foto')) {
                $values[$key] = $default;
            }
        }
        $this->form->fill($values);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make()->tabs([
                Tab::make('Identitas')->icon('heroicon-o-identification')->columns(2)->schema([
                    TextInput::make('site_name')->label('Nama portal')->required(),
                    TextInput::make('site_full')->label('Nama lengkap')->required(),
                    TextInput::make('agency')->label('Walidata (nama dinas)')->required(),
                    TextInput::make('agency_short')->label('Nama singkat dinas')->required(),
                    FileUpload::make('logo')->label('Logo / lambang daerah')->image()->disk('public')->directory('situs')->helperText('PNG transparan disarankan. Kosongkan untuk memakai lambang bawaan.')->columnSpanFull(),
                ]),
                Tab::make('Beranda')->icon('heroicon-o-home')->schema([
                    TextInput::make('hero_title')->label('Judul (untuk SEO)'),
                    Textarea::make('hero_subtitle')->label('Deskripsi beranda')->rows(3),
                    TextInput::make('search_words')->label('Contoh kata kunci pencarian')->helperText('Pisahkan dengan tanda | (garis tegak). Muncul bergantian di kotak pencarian.'),
                ]),
                Tab::make('Pimpinan')->icon('heroicon-o-user-group')->columns(2)->schema([
                    TextInput::make('bupati_nama')->label('Nama lengkap Bupati')->required(),
                    TextInput::make('wabup_nama')->label('Nama lengkap Wakil Bupati')->required(),
                    FileUpload::make('bupati_foto')->label('Foto Bupati')->image()->disk('public')->directory('pimpinan')->helperText('PNG latar transparan, potret setengah badan. Kosongkan untuk memakai foto bawaan.'),
                    FileUpload::make('wabup_foto')->label('Foto Wakil Bupati')->image()->disk('public')->directory('pimpinan')->helperText('PNG latar transparan, potret setengah badan. Kosongkan untuk memakai foto bawaan.'),
                    TextInput::make('pimpinan_periode')->label('Masa jabatan'),
                    Textarea::make('pimpinan_pesan')->label('Teks pengantar di beranda')->rows(3)->columnSpanFull(),
                ]),
                Tab::make('Kontak')->icon('heroicon-o-map-pin')->columns(2)->schema([
                    Textarea::make('address')->label('Alamat kantor')->rows(2)->columnSpanFull(),
                    TextInput::make('email')->email(),
                    TextInput::make('phone')->label('Telepon'),
                    TextInput::make('whatsapp')->label('WhatsApp (format 628…)'),
                    TextInput::make('office_hours')->label('Jam layanan'),
                ]),
                Tab::make('Tautan')->icon('heroicon-o-link')->columns(2)->schema([
                    TextInput::make('portal_url')->label('Portal Pemkab Pangkep')->url(),
                    TextInput::make('sdi_url')->label('Satu Data Indonesia')->url(),
                    TextInput::make('bps_url')->label('BPS Kabupaten')->url(),
                    TextInput::make('ppid_url')->label('PPID')->url(),
                    TextInput::make('instagram')->url(),
                    TextInput::make('youtube')->url(),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([Action::make('save')->label('Simpan pengaturan')->submit('save')->keyBindings(['mod+s'])]),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        foreach (self::KEYS as $key) {
            if (! array_key_exists($key, $data)) {
                continue;
            }
            $value = $data[$key];
            if (in_array($key, ['logo', 'bupati_foto', 'wabup_foto'], true) && blank($value)) {
                continue;
            }
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        cache()->forget('settings.all');

        Notification::make()->success()->title('Pengaturan tersimpan')->send();
    }
}
