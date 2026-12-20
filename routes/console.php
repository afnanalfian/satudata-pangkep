<?php

use App\Models\Integration;
use App\Support\IntegrationSync;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('satudata:sync', function () {
    $items = Integration::whereNotNull('api_url')->where('status', '!=', 'nonaktif')->get();
    foreach ($items as $i) {
        $this->line(($i->system).': '.(IntegrationSync::run($i) ? '<info>berhasil</info>' : '<error>gagal</error>'));
    }
    $this->info($items->count().' integrasi diperiksa.');
})->purpose('Tarik ulang data integrasi dari API aplikasi sumber');

Schedule::command('satudata:sync')->hourly();
