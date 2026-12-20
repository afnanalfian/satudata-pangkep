<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ===================== PRODUSEN DATA (Perangkat Daerah) =====================
        Schema::create('organizations', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('short', 40);              // akronim, mis. DISDIKBUD
            $t->string('slug')->unique();
            $t->string('type', 30)->default('dinas'); // sekretariat | badan | dinas | kecamatan | lainnya
            $t->text('description')->nullable();
            $t->string('head_name')->nullable();
            $t->string('address')->nullable();
            $t->string('email')->nullable();
            $t->string('phone', 30)->nullable();
            $t->string('website')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::table('users', function (Blueprint $t) {
            $t->string('nip_nipppk', 50)->nullable()->unique();
            $t->string('jabatan')->nullable();
            $t->string('nomor_telepon', 20)->nullable();
            $t->string('avatar')->nullable();
            $t->string('role', 20)->default('produsen'); // super_admin | walidata | pembina | produsen | pimpinan
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->boolean('is_active')->default(true);
            $t->timestamp('last_login_at')->nullable();
            $t->text('app_authentication_secret')->nullable();
            $t->text('app_authentication_recovery_codes')->nullable();
        });

        // ===================== KATEGORI SEKTORAL =====================
        Schema::create('sectors', function (Blueprint $t) {
            $t->id();
            $t->string('code', 5)->unique();      // mis. PKS
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('icon')->default('heroicon-o-squares-2x2');
            $t->string('color', 9)->default('#2f4bff');
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        // ===================== DATASET =====================
        Schema::create('datasets', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('code', 40)->nullable();          // kode dataset, mis. DINKES/014
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sector_id')->constrained()->cascadeOnDelete();
            $t->string('nature', 20)->default('non_prioritas'); // prioritas | non_prioritas
            $t->boolean('is_sdgs')->default(false);
            $t->boolean('is_spm')->default(false);
            $t->string('frequency', 20)->default('tahunan'); // tahunan | semesteran | triwulanan | bulanan
            $t->string('unit', 40)->nullable();          // satuan nilai, mis. Jiwa, %, Unit
            $t->string('dimension', 60)->nullable();     // label rincian, mis. Kecamatan, Jenis Kelamin
            $t->string('chart', 10)->default('bar');     // bar | line | hbar | donut
            $t->text('description')->nullable();
            $t->text('methodology')->nullable();
            $t->string('source')->nullable();
            $t->string('license', 60)->default('CC BY 4.0');
            $t->string('tags')->nullable();
            $t->boolean('is_available')->default(true);  // data tersedia / belum tersedia
            $t->string('status', 15)->default('published'); // draft | review | published | rejected
            $t->text('review_note')->nullable();
            $t->unsignedInteger('views')->default(0);
            $t->unsignedInteger('downloads')->default(0);
            $t->date('input_at')->nullable();            // tanggal input pertama
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['status', 'nature']);
        });

        Schema::create('dataset_values', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('year');
            $t->string('label')->default('Total');      // nilai rincian (mis. nama kecamatan)
            $t->decimal('value', 18, 2)->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->index(['dataset_id', 'year']);
        });

        // ===================== METADATA STATISTIK (Kegiatan, Variabel, Indikator) =====================
        Schema::create('activities', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('year');
            $t->string('stat_type', 30)->default('sektoral');      // sektoral | khusus | dasar
            $t->string('sector_label')->nullable();                // sektor kegiatan (mis. Pembangunan)
            $t->string('method', 40)->default('kompilasi');        // survei | kompilasi | sensus | studi
            $t->string('pic')->nullable();                         // penanggung jawab
            $t->string('frequency', 20)->default('tahunan');
            $t->string('coverage')->default('Kabupaten');
            $t->text('background')->nullable();
            $t->text('purpose')->nullable();
            $t->string('romantik_code', 40)->nullable();           // nomor rekomendasi BPS
            $t->string('status', 15)->default('published');
            $t->unsignedInteger('views')->default(0);
            $t->timestamps();
        });

        Schema::create('variables', function (Blueprint $t) {
            $t->id();
            $t->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('alias')->nullable();
            $t->text('definition')->nullable();
            $t->text('concept')->nullable();          // baris dipisah enter
            $t->string('measure')->nullable();        // ukuran
            $t->string('unit')->nullable();           // satuan
            $t->string('data_type', 20)->default('numerik');
            $t->string('reference')->nullable();
            $t->timestamps();
        });

        Schema::create('indicators', function (Blueprint $t) {
            $t->id();
            $t->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->text('definition')->nullable();
            $t->text('concept')->nullable();
            $t->string('formula')->nullable();
            $t->text('interpretation')->nullable();
            $t->string('measure')->nullable();
            $t->string('unit')->nullable();
            $t->string('level', 20)->default('outcome'); // input | output | outcome | impact
            $t->timestamps();
        });

        // ===================== DISEMINASI =====================
        Schema::create('publications', function (Blueprint $t) {
            $t->id();
            $t->string('type', 15)->default('dokumen');   // dokumen | infografis | video
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('subtitle')->nullable();           // tulisan kecil di sampul
            $t->foreignId('sector_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->string('cover')->nullable();
            $t->string('cover_style', 15)->default('grid'); // gaya sampul otomatis bila tanpa gambar
            $t->text('excerpt')->nullable();
            $t->longText('body')->nullable();
            $t->string('file')->nullable();
            $t->string('youtube_id', 20)->nullable();
            $t->unsignedSmallInteger('pages')->nullable();
            $t->unsignedInteger('views')->default(0);
            $t->unsignedInteger('downloads')->default(0);
            $t->boolean('is_published')->default(true);
            $t->boolean('is_featured')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        // ===================== INTEGRASI DATA =====================
        Schema::create('integrations', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('system', 30);                 // mis. SIMPUS
            $t->string('system_name');                // kepanjangan
            $t->string('owner');                      // pengelola
            $t->text('description')->nullable();
            $t->string('icon')->default('heroicon-o-arrows-right-left');
            $t->string('color', 9)->default('#2f4bff');
            $t->string('api_url')->nullable();        // bila diisi, data ditarik otomatis (php artisan satudata:sync)
            $t->string('refresh', 20)->default('harian');
            $t->json('payload')->nullable();          // {stats:[...], chart:{...}, table:{...}}
            $t->string('status', 15)->default('aktif'); // aktif | pemeliharaan | nonaktif
            $t->timestamp('synced_at')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        // ===================== TATA KELOLA =====================
        Schema::create('action_plans', function (Blueprint $t) {
            $t->id();
            $t->unsignedSmallInteger('year');
            $t->unsignedSmallInteger('number')->default(1);
            $t->text('problem');
            $t->text('action');
            $t->string('pic');
            $t->text('indicator');
            $t->text('target');
            $t->string('timeline');
            $t->unsignedTinyInteger('progress')->default(0);
            $t->timestamps();
        });

        Schema::create('data_requests', function (Blueprint $t) {
            $t->id();
            $t->string('ticket', 20)->unique();
            $t->string('name');
            $t->string('email');
            $t->string('phone', 30)->nullable();
            $t->string('institution')->nullable();
            $t->string('profession', 40)->nullable();
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->string('data_title');
            $t->text('purpose');
            $t->string('period')->nullable();
            $t->string('format', 20)->default('CSV');
            $t->string('status', 15)->default('baru'); // baru | diproses | selesai | ditolak
            $t->text('response')->nullable();
            $t->string('response_file')->nullable();
            $t->timestamp('responded_at')->nullable();
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->longText('body')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('question');
            $t->text('answer');
            $t->string('group')->default('Umum');
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action', 30);
            $t->nullableMorphs('subject');
            $t->string('description');
            $t->json('changes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'settings', 'faqs', 'pages', 'data_requests', 'action_plans', 'integrations', 'publications',
            'indicators', 'variables', 'activities', 'dataset_values', 'datasets', 'sectors'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('organization_id');
            $t->dropColumn(['nip_nipppk', 'jabatan', 'nomor_telepon', 'avatar', 'role', 'is_active', 'last_login_at', 'app_authentication_secret', 'app_authentication_recovery_codes']);
        });
        Schema::dropIfExists('organizations');
    }
};
