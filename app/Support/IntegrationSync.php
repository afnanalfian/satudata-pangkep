<?php

namespace App\Support;

use App\Models\Integration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Menarik data integrasi dari API aplikasi sumber.
 * Respons JSON diharapkan berisi kunci: stats, chart, table, share (lihat contoh di panel admin).
 * Jika aplikasi sumber memakai format lain, buat adaptor di sini berdasarkan kolom `system`.
 */
class IntegrationSync
{
    public static function run(Integration $i): bool
    {
        if (blank($i->api_url)) {
            return false;
        }
        try {
            $res = Http::timeout(15)->acceptJson()->get($i->api_url);
            if (! $res->ok()) {
                return false;
            }
            $json = $res->json();
            $payload = is_array($json) && array_intersect(array_keys($json), ['stats', 'chart', 'table', 'share'])
                ? array_intersect_key($json, array_flip(['stats', 'chart', 'table', 'share']))
                : ($json['data'] ?? null);
            if (! is_array($payload)) {
                return false;
            }
            $i->update(['payload' => $payload, 'synced_at' => now(), 'status' => 'aktif']);

            return true;
        } catch (\Throwable $e) {
            Log::warning('Sinkron integrasi gagal: '.$i->system, ['error' => $e->getMessage()]);

            return false;
        }
    }
}
