<?php

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('media_url')) {
    /**
     * Resolve an image/file reference: full URL, bundled public asset (images/...), or file on the public disk.
     */
    function media_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }
        if (Str::startsWith($path, ['images/', '/images/', 'files/', '/files/'])) {
            return asset(ltrim($path, '/'));
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default);
        } catch (Throwable) {
            return $default;
        }
    }
}

if (! function_exists('tgl')) {
    function tgl($date, string $format = 'D MMMM Y'): string
    {
        return $date ? Carbon::parse($date)->locale('id')->isoFormat($format) : '-';
    }
}

if (! function_exists('rupiah')) {
    function rupiah(?int $n, bool $prefix = true): string
    {
        return $n === null ? '–' : ($prefix ? 'Rp' : '').number_format($n, 0, ',', '.');
    }
}

if (! function_exists('persen')) {
    function persen(?float $n, int $dec = 1, bool $sign = false): string
    {
        if ($n === null) {
            return '–';
        }

        return ($sign && $n > 0 ? '+' : '').number_format($n, $dec, ',', '.').'%';
    }
}

if (! function_exists('angka')) {
    function angka(int|float|null $n, int $dec = 0): string
    {
        return $n === null ? '–' : number_format($n, $dec, ',', '.');
    }
}
