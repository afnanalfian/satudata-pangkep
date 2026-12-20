<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\Str;

/** Komponen form/tabel yang dipakai berulang di panel admin. */
class Fields
{
    public const COLORS = [
        'sky' => 'Biru Langit', 'blue' => 'Biru', 'indigo' => 'Indigo', 'violet' => 'Ungu', 'pink' => 'Pink',
        'rose' => 'Rose', 'red' => 'Merah', 'orange' => 'Oranye', 'amber' => 'Amber', 'yellow' => 'Kuning',
        'lime' => 'Lime', 'emerald' => 'Hijau', 'teal' => 'Teal', 'cyan' => 'Cyan', 'slate' => 'Abu-abu',
    ];

    public static function image(string $name, string $directory, string $label = 'Gambar'): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->imageEditor()
            ->disk('public')
            ->directory($directory)
            ->maxSize(4096)
            ->helperText('JPG/PNG/WebP, maks. 4 MB.')
            // Jangan menimpa gambar lama (mis. URL bawaan) bila tidak mengunggah file baru
            ->dehydrated(fn ($state) => filled($state));
    }

    public static function imageColumn(string $name, string $label = 'Gambar'): ImageColumn
    {
        return ImageColumn::make($name)
            ->label($label)
            ->getStateUsing(fn ($record) => media_url(data_get($record, $name)))
            ->square();
    }

    public static function title(string $name = 'title', string $label = 'Judul'): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->required()
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                if (($get('slug') ?? '') === Str::slug((string) $old)) {
                    $set('slug', Str::slug((string) $state));
                }
            });
    }

    public static function slug(string $table): TextInput
    {
        return TextInput::make('slug')
            ->label('Slug (URL)')
            ->required()
            ->maxLength(255)
            ->unique($table, 'slug', ignoreRecord: true)
            ->helperText('Terisi otomatis dari judul.');
    }

    public static function color(string $name = 'color'): Select
    {
        return Select::make($name)->label('Warna')->options(self::COLORS)->default('sky')->required()->native(false);
    }

    public static function icon(string $name = 'icon'): TextInput
    {
        return TextInput::make($name)
            ->label('Ikon')
            ->default('heroicon-o-squares-2x2')
            ->required()
            ->helperText('Nama ikon Heroicons, mis. heroicon-o-map. Lihat heroicons.com');
    }
}
