<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Sector;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Perangkat daerah (produsen data) dan kategori sektoral. Nama OPD contoh, sesuaikan dengan SOTK terbaru. */
class MasterSeeder extends Seeder
{
    public const KECAMATAN = [
        'Pangkajene' => 45, 'Minasatene' => 37, 'Balocci' => 18, 'Tondong Tallasa' => 10, 'Bungoro' => 45,
        'Labakkang' => 49, "Ma'rang" => 33, 'Segeri' => 22, 'Mandalle' => 15, 'Liukang Tangaya' => 20,
        'Liukang Kalmas' => 14, 'Liukang Tupabbiring' => 18, 'Liukang Tupabbiring Utara' => 13,
    ];

    public const ORGS = [
        ['SETDA', 'Sekretariat Daerah', 'sekretariat'],
        ['SETWAN', 'Sekretariat DPRD', 'sekretariat'],
        ['INSPEKTORAT', 'Inspektorat Daerah', 'lainnya'],
        ['BAPPELITBANGDA', 'Badan Perencanaan Pembangunan, Penelitian dan Pengembangan Daerah', 'badan'],
        ['BKAD', 'Badan Keuangan dan Aset Daerah', 'badan'],
        ['BAPENDA', 'Badan Pendapatan Daerah', 'badan'],
        ['BKPSDM', 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia', 'badan'],
        ['BPBD', 'Badan Penanggulangan Bencana Daerah', 'badan'],
        ['KESBANGPOL', 'Badan Kesatuan Bangsa dan Politik', 'badan'],
        ['DISDIKBUD', 'Dinas Pendidikan dan Kebudayaan', 'dinas'],
        ['DINKES', 'Dinas Kesehatan', 'dinas'],
        ['RSUD', 'RSUD Kabupaten Pangkajene dan Kepulauan', 'lainnya'],
        ['DINSOS', 'Dinas Sosial', 'dinas'],
        ['DPUTR', 'Dinas Pekerjaan Umum dan Tata Ruang', 'dinas'],
        ['PERKIMTAN', 'Dinas Perumahan, Kawasan Permukiman dan Pertanahan', 'dinas'],
        ['SATPOLPP', 'Satuan Polisi Pamong Praja dan Pemadam Kebakaran', 'dinas'],
        ['DLH', 'Dinas Lingkungan Hidup', 'dinas'],
        ['DISDUKCAPIL', 'Dinas Kependudukan dan Pencatatan Sipil', 'dinas'],
        ['DPMD', 'Dinas Pemberdayaan Masyarakat dan Desa', 'dinas'],
        ['DPPKBP3A', 'Dinas Pengendalian Penduduk, KB, Pemberdayaan Perempuan dan Perlindungan Anak', 'dinas'],
        ['DISHUB', 'Dinas Perhubungan', 'dinas'],
        ['DISKOMINFO', 'Dinas Komunikasi, Informatika, Statistik dan Persandian', 'dinas'],
        ['DISKOPUMDAG', 'Dinas Koperasi, UKM, Perdagangan dan Perindustrian', 'dinas'],
        ['DPMPTSP', 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'dinas'],
        ['DISPORAPAR', 'Dinas Kepemudaan, Olahraga dan Pariwisata', 'dinas'],
        ['DISPUSIP', 'Dinas Perpustakaan dan Kearsipan', 'dinas'],
        ['DISNAKER', 'Dinas Tenaga Kerja', 'dinas'],
        ['DISPERTAN', 'Dinas Pertanian', 'dinas'],
        ['DKP', 'Dinas Ketahanan Pangan', 'dinas'],
        ['DISKAN', 'Dinas Perikanan', 'dinas'],
    ];

    public const SECTORS = [
        ['PDK', 'Pendidikan & Kebudayaan', 'heroicon-o-academic-cap', '#2f4bff', 'Sekolah, guru, murid, angka partisipasi, cagar budaya dan literasi.'],
        ['KES', 'Kesehatan', 'heroicon-o-heart', '#f26b4b', 'Fasilitas & tenaga kesehatan, gizi, imunisasi, penyakit dan layanan rumah sakit.'],
        ['SOS', 'Sosial & Pemberdayaan', 'heroicon-o-hand-raised', '#12a37f', 'Perlindungan sosial, desa, perempuan dan anak, serta keluarga berencana.'],
        ['KPD', 'Kependudukan & Tenaga Kerja', 'heroicon-o-user-group', '#8f5cf0', 'Jumlah dan struktur penduduk, dokumen kependudukan, angkatan kerja.'],
        ['EKO', 'Ekonomi & Pariwisata', 'heroicon-o-building-storefront', '#e6a100', 'UMKM, koperasi, perdagangan, investasi, perizinan dan kunjungan wisata.'],
        ['PTN', 'Pertanian, Perikanan & Pangan', 'heroicon-o-sparkles', '#0aa5c2', 'Produksi padi, rumput laut, ikan, peternakan dan ketersediaan pangan.'],
        ['INF', 'Infrastruktur & Lingkungan', 'heroicon-o-wrench-screwdriver', '#2236db', 'Jalan, air minum, sanitasi, permukiman, persampahan dan lingkungan hidup.'],
        ['PEM', 'Pemerintahan & Keuangan', 'heroicon-o-building-library', '#dc4d2c', 'Aparatur, anggaran, pendapatan, aset, pengawasan dan layanan publik.'],
        ['TRB', 'Ketertiban & Kebencanaan', 'heroicon-o-shield-check', '#0f8a6b', 'Kejadian bencana, kebakaran, ketertiban umum dan kewaspadaan dini.'],
        ['KWL', 'Kewilayahan & Transportasi', 'heroicon-o-map', '#7448d6', 'Wilayah administrasi, pulau, geospasial, perhubungan darat dan laut.'],
    ];

    public function run(): void
    {
        foreach (self::SECTORS as $i => [$code, $name, $icon, $color, $desc]) {
            Sector::create(['code' => $code, 'name' => $name, 'slug' => Str::slug($name), 'icon' => $icon, 'color' => $color, 'description' => $desc, 'sort' => $i]);
        }

        foreach (self::ORGS as [$short, $name, $type]) {
            Organization::create([
                'short' => $short, 'name' => $name, 'slug' => Str::slug($short), 'type' => $type,
                'description' => $name.' Kabupaten Pangkajene dan Kepulauan sebagai produsen data sektoral sesuai urusan pemerintahan yang diampu.',
                'address' => 'Jl. Sultan Hasanuddin, Pangkajene, Kabupaten Pangkajene dan Kepulauan',
                'email' => Str::lower($short).'@pangkepkab.go.id',
                'phone' => '(0410) 21'.str_pad((string) (crc32($short) % 1000), 3, '0', STR_PAD_LEFT),
            ]);
        }

        foreach (array_keys(self::KECAMATAN) as $kec) {
            $short = 'KEC '.Str::upper(Str::limit(str_replace(["'", ' '], '', $kec), 10, ''));
            Organization::create([
                'short' => $short, 'name' => 'Kecamatan '.$kec, 'slug' => Str::slug('kecamatan '.$kec), 'type' => 'kecamatan',
                'description' => 'Kantor Kecamatan '.$kec.' sebagai produsen data kewilayahan tingkat kecamatan, desa dan kelurahan.',
                'address' => 'Kantor Camat '.$kec,
            ]);
        }
    }
}
