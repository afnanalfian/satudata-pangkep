<?php

namespace Tests\Feature;

use App\Filament\Resources\DatasetResource\Pages\EditDataset;
use App\Livewire\DataRequestForm;
use App\Models\Activity;
use App\Models\Dataset;
use App\Models\Integration;
use App\Models\Publication;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SatuDataTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_halaman_publik_bisa_dibuka(): void
    {
        $d = Dataset::published()->where('is_available', true)->first();
        $empty = Dataset::published()->where('is_available', false)->first();
        $urls = [
            '/', '/dataset', '/dataset?q=penduduk&sektor=KPD', '/dataset/'.$d->slug, '/dataset/'.$empty->slug,
            '/metadata', '/metadata?tab=variabel', '/metadata?tab=indikator', '/metadata/kegiatan/'.Activity::first()->slug,
            '/infografik', '/infografik/'.Sector::first()->slug, '/diseminasi', '/diseminasi?tipe=video', '/diseminasi/'.Publication::first()->slug,
            '/integrasi', '/integrasi/'.Integration::first()->slug, '/data-prioritas', '/produsen-data', '/produsen-data/dinkes',
            '/rencana-aksi', '/permintaan-data', '/developer', '/tentang', '/tentang/dasar-hukum', '/faq',
        ];
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_beranda_menampilkan_pimpinan_daerah(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Dr. H. Muhammad Yusran Lalogau, S.Pi, M.Si')
            ->assertSee('Drs. H. Abd. Rahman Assagaf, M.I.Kom')
            ->assertSee('images/pimpinan/bupati.png');

        $admin = User::where('role', 'super_admin')->first();
        $this->actingAs($admin)->get('/admin/pengaturan')->assertOk()->assertSee('Nama lengkap Bupati');
    }

    public function test_unduh_csv_json_dan_api(): void
    {
        $d = Dataset::published()->where('is_available', true)->with('values')->first();
        $csv = $this->get("/dataset/{$d->slug}/unduh/csv")->assertOk()->getContent();
        $this->assertStringContainsString((string) $d->years()[0], $csv);
        $this->get("/dataset/{$d->slug}/unduh/json")->assertOk()->assertJsonPath('slug', $d->slug);
        $this->assertGreaterThan($d->downloads, $d->fresh()->downloads);

        $this->getJson('/api/v1/datasets?q=penduduk')->assertOk()->assertJsonStructure(['data' => [['judul', 'produsen']], 'meta' => ['total']]);
        $this->getJson("/api/v1/datasets/{$d->slug}")->assertOk()->assertJsonPath('data.slug', $d->slug);
        $this->getJson('/api/v1/sektor')->assertOk();
        $this->getJson('/api/v1/statistik')->assertOk()->assertJsonPath('data.total', Dataset::published()->count());
    }

    public function test_draf_tidak_tampil_di_publik(): void
    {
        $d = Dataset::published()->first();
        $d->update(['status' => 'draft']);
        $this->get('/dataset/'.$d->slug)->assertNotFound();
        $this->getJson('/api/v1/datasets/'.$d->slug)->assertNotFound();
    }

    public function test_permintaan_data_mendapat_tiket(): void
    {
        Livewire::test(DataRequestForm::class)
            ->set('name', 'Andi')->set('email', 'andi@contoh.id')->set('profession', 'Mahasiswa / Pelajar')
            ->set('data_title', 'Jumlah nelayan per desa')->set('purpose', 'Untuk penelitian skripsi saya.')->set('agree', true)
            ->call('submit')->assertHasNoErrors()->assertSet('ticket', fn ($t) => str_starts_with($t, 'SD-'));
        $this->assertDatabaseHas('data_requests', ['name' => 'Andi', 'status' => 'baru']);
    }

    public function test_panel_admin_dan_hak_akses_produsen(): void
    {
        $admin = User::where('role', 'super_admin')->first();
        foreach (['/admin', '/admin/dataset', '/admin/dataset/create', '/admin/metadata', '/admin/produsen-data', '/admin/kategori-sektoral',
            '/admin/diseminasi', '/admin/integrasi', '/admin/rencana-aksi', '/admin/permintaan-data', '/admin/halaman', '/admin/faq',
            '/admin/pengguna', '/admin/pengaturan', '/admin/dataset/'.Dataset::first()->id.'/edit', '/admin/metadata/'.Activity::first()->id.'/edit'] as $url) {
            $r = $this->actingAs($admin)->get($url);
            $this->assertSame(200, $r->status(), $url.' -> '.$r->headers->get('Location'));
        }

        $this->flushSession();
        $produsen = User::where('role', 'produsen')->with('organization')->first();
        $own = Dataset::where('organization_id', $produsen->organization_id)->first();
        $other = Dataset::where('organization_id', '!=', $produsen->organization_id)->first();
        $this->actingAs($produsen)->get('/admin/dataset/'.$own->id.'/edit')->assertOk();
        $this->actingAs($produsen)->get('/admin/dataset/'.$other->id.'/edit')->assertNotFound();
        $this->actingAs($produsen)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($produsen)->get('/admin/pengaturan')->assertForbidden();
    }

    public function test_impor_csv_dataset(): void
    {
        $admin = User::where('role', 'walidata')->first();
        $d = Dataset::where('is_available', true)->first();
        $this->actingAs($admin);
        $page = Livewire::test(EditDataset::class, ['record' => $d->getRouteKey()]);
        $n = $page->instance()->importCsv("Kecamatan;2024;2025\nPangkajene;1.234;1.300,5\nBungoro;900;950", true);
        $this->assertSame(4, $n);
        $this->assertEquals(1300.5, (float) $d->values()->where('label', 'Pangkajene')->where('year', 2025)->value('value'));
        $this->assertEquals(1234, (float) $d->values()->where('label', 'Pangkajene')->where('year', 2024)->value('value'));
    }
}
