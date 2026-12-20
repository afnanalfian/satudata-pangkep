<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    /** Nilai bawaan pimpinan daerah untuk beranda (dipakai bila belum diisi di Pengaturan). */
    public const PIMPINAN = [
        'bupati_nama' => 'Dr. H. Muhammad Yusran Lalogau, S.Pi, M.Si',
        'bupati_foto' => 'images/pimpinan/bupati.png',
        'wabup_nama' => 'Drs. H. Abd. Rahman Assagaf, M.I.Kom',
        'wabup_foto' => 'images/pimpinan/wakil-bupati.png',
        'pimpinan_periode' => '2025–2029',
        'pimpinan_pesan' => 'Satu Data Pangkep mendukung kebijakan Satu Data Indonesia agar setiap perencanaan dan keputusan pembangunan daerah berpijak pada data yang akurat, mutakhir, dan dapat dibagipakaikan.',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = cache()->rememberForever('settings.all', fn () => static::pluck('value', 'key')->all());

        if (array_key_exists($key, static::PIMPINAN) && blank($all[$key] ?? null)) {
            return $default ?? static::PIMPINAN[$key];
        }

        return $all[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        cache()->forget('settings.all');
    }

    protected static function booted(): void
    {
        static::saved(fn () => cache()->forget('settings.all'));
        static::deleted(fn () => cache()->forget('settings.all'));
    }
}
