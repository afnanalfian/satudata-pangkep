<?php

namespace Database\Seeders;

use App\Models\ActionPlan;
use App\Models\DataRequest;
use App\Models\Faq;
use App\Models\Integration;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Publication;
use App\Models\Sector;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->pages();
        $this->faqs();
        $this->actionPlans();
        $this->publications();
        $this->integrations();
        $this->requests();
    }

    protected function settings(): void
    {
        foreach ([
            'site_name' => 'Satu Data Pangkep',
            'site_full' => 'Portal Satu Data Kabupaten Pangkajene dan Kepulauan',
            'agency' => 'Dinas Komunikasi, Informatika, Statistik dan Persandian',
            'agency_short' => 'Diskominfo SP Pangkep',
            'logo' => 'images/logo-pangkep.png',
            'hero_title' => 'Data daerah yang terbuka, rapi, dan siap dipakai.',
            'hero_subtitle' => 'Satu pintu untuk dataset, metadata statistik, dan infografik dari seluruh perangkat daerah Kabupaten Pangkajene dan Kepulauan.',
            'search_words' => 'jumlah penduduk per kecamatan|produksi rumput laut|prevalensi stunting|panjang jalan kabupaten|kunjungan wisatawan',
            'address' => 'Kantor Bupati Pangkep, Jl. Sultan Hasanuddin No. 1, Pangkajene, Kabupaten Pangkajene dan Kepulauan, Sulawesi Selatan 90611',
            'email' => 'satudata@pangkepkab.go.id',
            'phone' => '(0410) 21000',
            'whatsapp' => '6281100000000',
            'office_hours' => 'Senin–Jumat, 08.00–16.00 WITA',
            'portal_url' => 'https://pangkepkab.go.id',
            'ppid_url' => 'https://eppid.pangkepkab.go.id',
            'sdi_url' => 'https://data.go.id',
            'bps_url' => 'https://pangkepkab.bps.go.id',
            'instagram' => 'https://instagram.com/diskominfo.pangkep',
            'youtube' => 'https://youtube.com/@pemkabpangkep',
            'show_request_form' => '1',
            ...Setting::PIMPINAN,
        ] as $k => $v) {
            Setting::create(['key' => $k, 'value' => $v]);
        }
    }

    protected function pages(): void
    {
        Page::create(['slug' => 'tentang', 'title' => 'Tentang Satu Data Pangkep', 'subtitle' => 'Kebijakan tata kelola data pemerintah untuk menghasilkan data yang akurat, mutakhir, terpadu, dapat dipertanggungjawabkan, serta mudah diakses dan dibagipakaikan.', 'body' => <<<'HTML'
<p><strong>Satu Data Pangkep</strong> adalah portal resmi penyebarluasan data sektoral Pemerintah Kabupaten Pangkajene dan Kepulauan. Portal ini dikelola oleh Dinas Komunikasi, Informatika, Statistik dan Persandian selaku <em>Walidata</em>, bersama seluruh perangkat daerah sebagai <em>Produsen Data</em>, dan BPS Kabupaten Pangkajene dan Kepulauan sebagai <em>Pembina Data</em>.</p>
<h3>Prinsip Satu Data Indonesia</h3>
<ol>
<li><strong>Standar data</strong> — setiap data mengikuti konsep, definisi, klasifikasi, ukuran dan satuan yang baku.</li>
<li><strong>Metadata</strong> — setiap data dilengkapi informasi tentang sumber, cara pengumpulan, dan penanggung jawabnya.</li>
<li><strong>Interoperabilitas</strong> — data dapat dibagipakaikan antarsistem dalam format terbuka (CSV, JSON, API).</li>
<li><strong>Kode referensi dan data induk</strong> — wilayah, instansi, dan entitas lain memakai kode yang sama.</li>
</ol>
<h3>Apa yang bisa Anda lakukan di sini?</h3>
<ul>
<li>Mencari dan mengunduh dataset dalam format CSV, JSON, atau melalui API terbuka.</li>
<li>Membaca metadata kegiatan, variabel, dan indikator statistik.</li>
<li>Melihat infografik per kategori sektoral dan publikasi analisis data.</li>
<li>Mengajukan permintaan data yang belum tersedia.</li>
</ul>
HTML]);
        Page::create(['slug' => 'dasar-hukum', 'title' => 'Dasar Hukum', 'subtitle' => 'Regulasi yang menjadi landasan penyelenggaraan Satu Data di Kabupaten Pangkajene dan Kepulauan.', 'body' => <<<'HTML'
<ul>
<li>Undang-Undang Nomor 16 Tahun 1997 tentang Statistik.</li>
<li>Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.</li>
<li>Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.</li>
<li>Peraturan Presiden Nomor 39 Tahun 2019 tentang Satu Data Indonesia.</li>
<li>Peraturan Presiden Nomor 95 Tahun 2018 tentang Sistem Pemerintahan Berbasis Elektronik.</li>
<li>Peraturan BPS Nomor 4 Tahun 2022 tentang Penyelenggaraan Statistik Sektoral.</li>
<li>Peraturan Bupati Pangkajene dan Kepulauan tentang Penyelenggaraan Satu Data Daerah <em>(nomor menyesuaikan dokumen resmi)</em>.</li>
</ul>
HTML]);
        Page::create(['slug' => 'forum-satu-data', 'title' => 'Forum Satu Data', 'subtitle' => 'Wadah komunikasi dan koordinasi penyelenggaraan Satu Data di tingkat daerah.', 'body' => <<<'HTML'
<p>Forum Satu Data Kabupaten Pangkajene dan Kepulauan diketuai oleh Sekretaris Daerah, dengan Bappelitbangda sebagai koordinator, Diskominfo SP sebagai walidata, BPS sebagai pembina data, dan seluruh perangkat daerah sebagai produsen data.</p>
<p>Forum menetapkan <strong>Daftar Data Prioritas</strong> setiap tahun, yaitu data terpilih yang akan dikumpulkan pada tahun berikutnya dan disepakati dalam forum. Daftar ini menjadi acuan produsen data dalam memenuhi kebutuhan perencanaan pembangunan daerah, RPJMD, SDGs, dan Standar Pelayanan Minimal.</p>
HTML]);
        Page::create(['slug' => 'kebijakan-data', 'title' => 'Kebijakan Penggunaan Data', 'subtitle' => 'Ketentuan lisensi dan pengutipan data.', 'body' => <<<'HTML'
<p>Kecuali dinyatakan lain, seluruh dataset di portal ini dirilis dengan lisensi <strong>Creative Commons Attribution 4.0 (CC BY 4.0)</strong>. Anda bebas menyalin, menyebarluaskan, dan mengolah data, termasuk untuk keperluan komersial, dengan mencantumkan sumber.</p>
<p>Format kutipan yang disarankan: <code>[Nama Produsen Data]. ([Tahun]). [Judul Dataset]. Satu Data Kabupaten Pangkajene dan Kepulauan. [URL]</code></p>
<p>Portal ini tidak memuat data pribadi. Data yang dikecualikan menurut UU Keterbukaan Informasi Publik dan UU Pelindungan Data Pribadi tidak dipublikasikan.</p>
HTML]);
    }

    protected function faqs(): void
    {
        foreach ([
            ['Apa itu Satu Data Pangkep?', 'Portal resmi Pemerintah Kabupaten Pangkajene dan Kepulauan untuk menyebarluaskan data sektoral dari seluruh perangkat daerah dalam satu pintu, sesuai Perpres 39/2019 tentang Satu Data Indonesia.', 'Umum'],
            ['Apakah data di portal ini gratis?', 'Ya. Semua dataset dapat diunduh gratis tanpa perlu mendaftar, dengan lisensi CC BY 4.0. Cukup cantumkan sumber datanya.', 'Umum'],
            ['Apa beda dataset, metadata, dan infografik?', 'Dataset adalah tabel angka yang bisa diolah. Metadata menjelaskan kegiatan, variabel, dan indikator di balik data tersebut. Infografik menyajikan ringkasan data dalam bentuk visual.', 'Data'],
            ['Apa itu Data Prioritas?', 'Data terpilih yang disepakati dalam Forum Satu Data untuk dikumpulkan dan dimutakhirkan setiap tahun karena dibutuhkan untuk perencanaan pembangunan, SDGs, dan SPM.', 'Data'],
            ['Dalam format apa data bisa diunduh?', 'CSV (bisa dibuka di Excel/Google Sheets) dan JSON. Pengembang juga dapat mengakses API terbuka tanpa kunci.', 'Data'],
            ['Data yang saya cari tidak ada, bagaimana?', 'Ajukan lewat menu Permintaan Data. Anda akan mendapat nomor tiket untuk memantau prosesnya. Walidata akan meneruskan ke produsen data terkait.', 'Layanan'],
            ['Berapa lama permintaan data diproses?', 'Paling lama 10 hari kerja dan dapat diperpanjang 7 hari kerja, mengikuti ketentuan layanan informasi publik.', 'Layanan'],
            ['Saya operator OPD, bagaimana cara mengunggah data?', 'Masuk ke panel admin dengan akun Produsen Data dari walidata. Tambahkan dataset, isi nilainya, lalu ajukan untuk diverifikasi. Data terbit setelah disetujui walidata.', 'Produsen Data'],
        ] as $i => [$q, $a, $g]) {
            Faq::create(['question' => $q, 'answer' => $a, 'group' => $g, 'sort' => $i]);
        }
    }

    protected function actionPlans(): void
    {
        foreach ([
            [2026, 1, 'Forum Satu Data belum memiliki rencana kegiatan forum data yang terjadwal.', 'Penyusunan agenda dan rapat koordinasi Forum Satu Data triwulanan.', 'Diskominfo SP', 'Tersusunnya kalender kegiatan forum dan notulensi rapat.', '4 kali rapat forum dalam setahun.', 'Januari – Desember 2026', 75],
            [2026, 2, 'Daftar data prioritas belum seluruhnya terisi di portal.', 'Pendampingan pengisian data prioritas bagi produsen data.', 'Diskominfo SP', 'Daftar data prioritas yang telah terisi di portal Satu Data.', '90% data prioritas terinput dan terverifikasi.', 'Januari – Juni 2026', 68],
            [2026, 3, 'Sebagian data belum dilengkapi metadata standar.', 'Kegiatan pemeriksaan data dan penyusunan metadata bersama BPS.', 'Diskominfo SP & BPS', 'Data yang sudah terkumpul memenuhi standar data statistik dan memiliki metadata.', '75% dataset memiliki metadata kegiatan, variabel dan indikator.', 'Februari – Agustus 2026', 52],
            [2026, 4, 'Kapasitas SDM statistik di perangkat daerah masih terbatas.', 'Bimbingan teknis statistik sektoral dan pengelolaan data bagi operator OPD.', 'Diskominfo SP & BPS', 'Operator OPD memahami standar data dan metadata.', '60 operator mengikuti bimtek.', 'Maret – Mei 2026', 100],
            [2026, 5, 'Data dari aplikasi sektoral belum terintegrasi otomatis.', 'Integrasi API aplikasi SIMPUS, SIAK, dan Info Pangan ke portal.', 'Diskominfo SP', 'Data aplikasi tampil otomatis di menu Integrasi Data.', '5 aplikasi terintegrasi.', 'April – Oktober 2026', 60],
            [2026, 6, 'Nilai EPSS (Evaluasi Penyelenggaraan Statistik Sektoral) belum optimal.', 'Pemenuhan bukti dukung EPSS dan pembinaan oleh BPS.', 'Diskominfo SP & seluruh OPD', 'Meningkatnya nilai Indeks Pembangunan Statistik.', 'Nilai IPS minimal 2,60 (kategori Baik).', 'Juni – November 2026', 40],
        ] as [$y, $n, $p, $a, $pic, $ind, $t, $tl, $pr]) {
            ActionPlan::create(['year' => $y, 'number' => $n, 'problem' => $p, 'action' => $a, 'pic' => $pic, 'indicator' => $ind, 'target' => $t, 'timeline' => $tl, 'progress' => $pr]);
        }
    }

    protected function publications(): void
    {
        $s = Sector::pluck('id', 'code');
        $o = Organization::pluck('id', 'short');
        foreach ([
            ['dokumen', 'Pangkep dalam Angka Sektoral 2026', 'Ringkasan data sektoral', 'PEM', 'DISKOMINFO', 'grid', 'Kompilasi data prioritas dari 30 perangkat daerah: penduduk, pendidikan, kesehatan, ekonomi, hingga infrastruktur, disajikan dalam satu buku saku.', 88, true],
            ['dokumen', 'Potret Rumput Laut Pangkep 2025', 'Dari pesisir ke pasar ekspor', 'PTN', 'DISKAN', 'wave', 'Pangkep adalah salah satu sentra rumput laut Sulawesi Selatan. Kajian ini memetakan produksi per kecamatan, harga di tingkat pembudidaya, dan peluang hilirisasi.', 46, true],
            ['dokumen', 'Kajian Stunting dan Gizi Balita 2025', 'Analisis data kesehatan', 'KES', 'DINKES', 'rings', 'Prevalensi stunting turun dalam lima tahun terakhir. Namun kecamatan kepulauan masih membutuhkan intervensi gizi yang lebih intensif.', 52, false],
            ['dokumen', 'Statistik Sektoral Pendidikan 2025/2026', 'Sekolah, guru, dan murid', 'PDK', 'DISDIKBUD', 'bars', 'Data jumlah satuan pendidikan, guru, murid, dan angka partisipasi sekolah per kecamatan tahun ajaran 2025/2026.', 64, false],
            ['dokumen', 'Profil Kemiskinan Daerah 2025', 'Analisis dan peta sebaran', 'SOS', 'BAPPELITBANGDA', 'grid', 'Garis kemiskinan, jumlah penduduk miskin, dan indeks kedalaman kemiskinan sebagai dasar penajaman program perlindungan sosial.', 40, false],
            ['dokumen', 'Laporan Evaluasi Penyelenggaraan Statistik Sektoral 2025', 'EPSS Kabupaten', 'PEM', 'DISKOMINFO', 'bars', 'Hasil evaluasi BPS atas penyelenggaraan statistik sektoral, catatan perbaikan, dan rencana aksi peningkatan nilai indeks.', 36, false],
            ['infografis', 'Sudah Layakkah Sanitasi di Wilayahmu?', null, 'INF', 'PERKIMTAN', 'rings', 'Rumah tangga disebut memiliki sanitasi layak jika memiliki fasilitas buang air besar sendiri atau bersama dengan tangki septik. Begini sebarannya per kecamatan.', null, true],
            ['infografis', 'Satu dari Empat Penduduk Pangkep adalah Pemuda', null, 'KPD', 'DISPORAPAR', 'grid', 'Pemuda adalah agen perubahan. Kenali jumlah, pendidikan, dan partisipasi pemuda Pangkep dari data terbaru.', null, false],
            ['infografis', 'Wisata Pangkep Makin Ramai', null, 'EKO', 'DISPORAPAR', 'wave', 'Kunjungan wisatawan ke Rammang-Rammang, Leang-Leang, dan pulau-pulau terus naik. Lihat tren lima tahun terakhir.', null, false],
            ['infografis', 'Peta Bencana Pangkep 2025', null, 'TRB', 'BPBD', 'bars', 'Banjir dan angin puting beliung mendominasi kejadian bencana. Kenali wilayah rawan di sekitarmu.', null, false],
            ['video', 'Mengenal Satu Data Pangkep dalam 3 Menit', null, 'PEM', 'DISKOMINFO', 'grid', 'Cara mencari, membaca, dan mengunduh data di portal Satu Data Pangkep.', null, true],
            ['video', 'Cerita Data: Barang Kebutuhan Pokok 2025', null, 'PTN', 'DKP', 'wave', 'Mengapa harga cabai dan bawang naik turun? Simak cerita data barang kebutuhan pokok Pangkep.', null, false],
            ['video', 'Akses Sanitasi Kabupaten Pangkep 2025', null, 'INF', 'PERKIMTAN', 'rings', 'Upaya bersama mewujudkan Pangkep bebas buang air besar sembarangan.', null, false],
            ['video', 'Potret Akses Pendidikan Dasar di Pulau', null, 'PDK', 'DISDIKBUD', 'bars', 'Bagaimana anak-anak di Liukang Tangaya dan Kalmas bersekolah? Data dan kisah dari lapangan.', null, false],
        ] as $i => [$type, $title, $sub, $sec, $org, $style, $excerpt, $pages, $featured]) {
            Publication::create([
                'type' => $type, 'title' => $title, 'subtitle' => $sub, 'sector_id' => $s[$sec], 'organization_id' => $o[$org],
                'cover_style' => $style, 'excerpt' => $excerpt,
                'body' => '<p>'.$excerpt.'</p><p>Publikasi ini disusun dari dataset yang tersedia di portal Satu Data Pangkep. Seluruh angka bersifat contoh dan dapat diperbarui oleh walidata melalui panel admin.</p>',
                'pages' => $pages, 'views' => 300 + ($i * 977) % 9000, 'downloads' => $type === 'dokumen' ? 120 + ($i * 613) % 5000 : 0,
                'is_featured' => $featured, 'published_at' => Carbon::create(2026, 12, 8)->subDays($i * 19),
            ]);
        }
    }

    protected function integrations(): void
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $kec = array_keys(MasterSeeder::KECAMATAN);
        $items = [
            ['Jumlah Penduduk Laki-laki dan Perempuan', 'SIAK', 'Sistem Informasi Administrasi Kependudukan', 'Dinas Kependudukan dan Pencatatan Sipil', 'heroicon-o-user-group', '#8f5cf0',
                ['stats' => [['Jumlah penduduk', 356812, 'Jiwa'], ['Laki-laki', 176245, 'Jiwa'], ['Perempuan', 180567, 'Jiwa'], ['Kartu keluarga', 108420, 'KK']],
                    'chart' => ['type' => 'bar', 'title' => 'Penduduk per kecamatan', 'labels' => $kec, 'series' => [['name' => 'Laki-laki', 'data' => array_map(fn ($w) => (int) round(176245 * $w / 339), MasterSeeder::KECAMATAN)], ['name' => 'Perempuan', 'data' => array_map(fn ($w) => (int) round(180567 * $w / 339), MasterSeeder::KECAMATAN)]]],
                    'share' => [['Laki-laki', 176245], ['Perempuan', 180567]]]],
            ['Data Kunjungan Puskesmas Hari Ini', 'SIMPUS', 'Sistem Informasi Manajemen Puskesmas', 'Puskesmas se-Kabupaten Pangkep', 'heroicon-o-building-office-2', '#12a37f',
                ['stats' => [['Kunjungan hari ini', 1284, 'Pasien'], ['Pasien baru', 312, 'Pasien'], ['Puskesmas melapor', 23, 'dari 25'], ['Rujukan', 41, 'Pasien']],
                    'chart' => ['type' => 'line', 'title' => 'Kunjungan 14 hari terakhir', 'labels' => array_map(fn ($d) => now()->subDays(13 - $d)->isoFormat('D MMM'), range(0, 13)), 'series' => [['name' => 'Kunjungan', 'data' => [1102, 1190, 1250, 980, 640, 1320, 1288, 1215, 1176, 1302, 902, 611, 1356, 1284]]]],
                    'table' => ['head' => ['Puskesmas', 'Kunjungan', 'Poli tersibuk'], 'rows' => [['Puskesmas Pangkajene', 142, 'Umum'], ['Puskesmas Minasatene', 118, 'KIA'], ['Puskesmas Bungoro', 109, 'Umum'], ['Puskesmas Labakkang', 104, 'Gigi'], ["Puskesmas Ma'rang", 96, 'Umum'], ['Puskesmas Segeri', 81, 'KIA']]]]],
            ['Daftar Ketersediaan Darah', 'SIMUDA', 'Sistem Informasi Manajemen Unit Donor Darah', 'UTD PMI Kabupaten Pangkep', 'heroicon-o-heart', '#f26b4b',
                ['stats' => [['Total stok', 214, 'Kantong'], ['Donor bulan ini', 386, 'Pendonor'], ['Permintaan hari ini', 17, 'Kantong']],
                    'chart' => ['type' => 'bar', 'title' => 'Stok per golongan darah', 'labels' => ['A+', 'B+', 'O+', 'AB+', 'A−', 'B−', 'O−', 'AB−'], 'series' => [['name' => 'WB/PRC', 'data' => [52, 61, 78, 17, 2, 1, 3, 0]]]]]],
            ['Harga Pangan Hari Ini', 'INFO PANGAN', 'Sistem Informasi Harga dan Ketersediaan Pangan', 'Dinas Ketahanan Pangan', 'heroicon-o-shopping-cart', '#e6a100',
                ['stats' => [['Komoditas dipantau', 26, 'Komoditas'], ['Pasar dipantau', 14, 'Pasar'], ['Status', 'Waspada', '3 komoditas naik >5%']],
                    'table' => ['head' => ['Komoditas', 'Harga rata-rata', 'Perubahan'], 'rows' => [['Beras Medium', 'Rp13.400/kg', '0,0%'], ['Cabai Rawit', 'Rp52.000/kg', '+6,1%'], ['Bawang Merah', 'Rp38.500/kg', '+5,4%'], ['Telur Ayam Ras', 'Rp27.800/kg', '−1,2%'], ['Minyak Goreng Curah', 'Rp17.200/lt', '+0,6%'], ['Gula Pasir', 'Rp17.900/kg', '0,0%']]]]],
            ['Ketersediaan Tempat Tidur RSUD', 'SIRANAP', 'Sistem Informasi Rawat Inap', 'RSUD Kabupaten Pangkep', 'heroicon-o-home-modern', '#0aa5c2',
                ['stats' => [['Tempat tidur', 186, 'Unit'], ['Terisi', 121, 'Unit'], ['Kosong', 65, 'Unit']],
                    'table' => ['head' => ['Ruang', 'Kapasitas', 'Terisi', 'Kosong'], 'rows' => [['VIP', 12, 8, 4], ['Kelas I', 24, 15, 9], ['Kelas II', 40, 27, 13], ['Kelas III', 72, 49, 23], ['ICU', 8, 6, 2], ['Isolasi', 10, 3, 7], ['Perinatologi', 20, 13, 7]]]]],
            ['Pengaduan Masyarakat SP4N-LAPOR!', 'LAPOR!', 'Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional', 'Bagian Organisasi Setda', 'heroicon-o-chat-bubble-left-right', '#2f4bff',
                ['stats' => [['Aduan tahun ini', 642, 'Laporan'], ['Selesai', 588, 'Laporan'], ['Rata-rata tindak lanjut', 3.4, 'Hari']],
                    'chart' => ['type' => 'bar', 'title' => 'Aduan per bulan 2026', 'labels' => $months, 'series' => [['name' => 'Masuk', 'data' => [48, 51, 62, 55, 49, 58, 61, 53, 57, 50, 52, 46]], ['name' => 'Selesai', 'data' => [46, 49, 58, 52, 47, 55, 57, 50, 53, 47, 44, 30]]]]]],
        ];
        foreach ($items as $i => [$title, $sys, $sysName, $owner, $icon, $color, $payload]) {
            Integration::create([
                'title' => $title, 'slug' => Str::slug($title), 'system' => $sys, 'system_name' => $sysName, 'owner' => $owner,
                'description' => 'Data ditarik otomatis dari '.$sys.' ('.$sysName.') melalui API dan diperbarui berkala tanpa input ulang.',
                'icon' => $icon, 'color' => $color, 'payload' => $payload, 'refresh' => $i === 1 || $i === 4 ? 'tiap jam' : 'harian',
                'status' => $i === 5 ? 'pemeliharaan' : 'aktif', 'synced_at' => now()->subMinutes(7 + $i * 23), 'sort' => $i,
            ]);
        }
    }

    protected function requests(): void
    {
        $o = Organization::pluck('id', 'short');
        foreach ([
            ['Nur Aisyah', 'Universitas Hasanuddin', 'Mahasiswa / Pelajar', 'DISKAN', 'Produksi rumput laut per desa 2020–2025', 'Penelitian skripsi tentang rantai pasok rumput laut.', 'selesai'],
            ['Andi Rahmat', 'Harian Pangkep Pos', 'Jurnalis / Media', 'DINKES', 'Jumlah kasus DBD per bulan tahun 2026', 'Bahan liputan kewaspadaan musim hujan.', 'diproses'],
            ['Muh. Fadli', 'CV Bahari Mandiri', 'Swasta / Bisnis', 'DPMPTSP', 'Jumlah izin usaha perikanan per kecamatan', 'Studi kelayakan pembangunan cold storage.', 'baru'],
            ['Sitti Hajar', 'Yayasan Pesisir Lestari', 'LSM / Komunitas', 'DLH', 'Data titik abrasi di pulau-pulau', 'Penyusunan program rehabilitasi mangrove.', 'baru'],
        ] as $i => [$name, $inst, $prof, $org, $title, $purpose, $status]) {
            DataRequest::create([
                'name' => $name, 'email' => 'pemohon'.($i + 1).'@contoh.id', 'institution' => $inst, 'profession' => $prof,
                'organization_id' => $o[$org], 'data_title' => $title, 'purpose' => $purpose, 'period' => '2020–2025', 'status' => $status,
                'response' => $status === 'selesai' ? 'Data telah dikirim ke email pemohon dan ditambahkan sebagai dataset publik.' : null,
                'responded_at' => $status === 'selesai' ? now()->subDays(3) : null, 'created_at' => now()->subDays(12 - $i * 3),
            ]);
        }
    }
}
