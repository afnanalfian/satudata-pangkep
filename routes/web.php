<?php

use App\Http\Controllers\ApiController as A;
use App\Http\Controllers\SiteController as S;
use Illuminate\Support\Facades\Route;

Route::get('/', [S::class, 'home'])->name('home');

// ===== Data =====
Route::view('/dataset', 'pages.datasets')->name('dataset');
Route::get('/dataset/{slug}', [S::class, 'dataset'])->name('dataset.show');
Route::get('/dataset/{slug}/unduh/{format}', [S::class, 'download'])->whereIn('format', ['csv', 'json'])->name('dataset.unduh');
Route::view('/metadata', 'pages.metadata')->name('metadata');
Route::get('/metadata/kegiatan/{slug}', [S::class, 'activity'])->name('metadata.kegiatan');
Route::get('/infografik', [S::class, 'infographic'])->name('infografik');
Route::get('/infografik/{slug}', [S::class, 'sector'])->name('infografik.sektor');
Route::get('/diseminasi', [S::class, 'publications'])->name('diseminasi');
Route::get('/diseminasi/{slug}', [S::class, 'publication'])->name('diseminasi.show');
Route::get('/diseminasi/{slug}/unduh', [S::class, 'publicationDownload'])->name('diseminasi.unduh');
Route::get('/integrasi', [S::class, 'integrations'])->name('integrasi');
Route::get('/integrasi/{slug}', [S::class, 'integration'])->name('integrasi.show');

// ===== Tata kelola =====
Route::view('/data-prioritas', 'pages.priority')->name('prioritas');
Route::get('/produsen-data', [S::class, 'organizations'])->name('produsen');
Route::get('/produsen-data/{slug}', [S::class, 'organization'])->name('produsen.show');
Route::get('/rencana-aksi', [S::class, 'actionPlans'])->name('rencana-aksi');

// ===== Layanan =====
Route::view('/permintaan-data', 'pages.request')->name('permintaan');
Route::get('/developer', [S::class, 'developer'])->name('developer');
Route::get('/tentang/{slug?}', [S::class, 'page'])->name('tentang');
Route::get('/faq', [S::class, 'faq'])->name('faq');

// ===== API terbuka (JSON, tanpa kunci) =====
Route::prefix('api/v1')->middleware('throttle:120,1')->group(function () {
    Route::get('/datasets', [A::class, 'datasets'])->name('api.datasets');
    Route::get('/datasets/{slug}', [A::class, 'dataset'])->name('api.dataset');
    Route::get('/sektor', [A::class, 'sectors'])->name('api.sectors');
    Route::get('/produsen', [A::class, 'organizations'])->name('api.organizations');
    Route::get('/statistik', [A::class, 'stats'])->name('api.stats');
});

// Alamat pendek
Route::redirect('/datasets', '/dataset');
Route::redirect('/infografis', '/infografik');
Route::redirect('/integrasi-data', '/integrasi');
Route::redirect('/login', '/admin/login')->name('login');
Route::redirect('/dashboard', '/admin');
