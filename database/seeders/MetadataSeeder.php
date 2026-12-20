<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/** Metadata statistik sektoral contoh: kegiatan beserta variabel dan indikatornya. */
class MetadataSeeder extends Seeder
{
    // [judul kegiatan, OPD, tahun, sektor kegiatan, cara, PJ, [variabel: nama, definisi, konsep, ukuran, satuan], [indikator: nama, definisi, rumus, ukuran, satuan]]
    public const ACTIVITIES = [
        ['Kompilasi Data Kependudukan Semester II', 'DISDUKCAPIL', 2026, 'Demografi dan Kependudukan', 'kompilasi', 'Kepala Bidang Pengelolaan Informasi Administrasi Kependudukan',
            [['Jenis Kelamin', 'Perbedaan antara perempuan dengan laki-laki secara biologis sejak seseorang lahir.', "Jenis Kelamin\nLaki-laki\nPerempuan", 'Kategori', '-'],
                ['Kelompok Umur', 'Pengelompokan penduduk berdasarkan umur dalam interval lima tahunan.', "Umur\nKelompok Umur Lima Tahunan", 'Tahun', 'Tahun'],
                ['Status Kepemilikan KTP-el', 'Keterangan apakah penduduk wajib KTP telah memiliki KTP elektronik.', "Wajib KTP\nKTP Elektronik", 'Kategori', '-']],
            [['Persentase Kepemilikan KTP-el', 'Perbandingan penduduk yang telah memiliki KTP-el terhadap penduduk wajib KTP.', '(Penduduk ber-KTP-el / Penduduk wajib KTP) × 100', 'Persentase', 'Persen'],
                ['Rasio Jenis Kelamin', 'Perbandingan jumlah penduduk laki-laki terhadap 100 penduduk perempuan.', '(Penduduk laki-laki / Penduduk perempuan) × 100', 'Rasio', 'Per 100 perempuan']]],
        ['Kompilasi Data Kepemilikan Akta Kematian', 'DISDUKCAPIL', 2026, 'Demografi dan Kependudukan', 'kompilasi', 'Sekretaris Dinas Kependudukan dan Pencatatan Sipil',
            [['Akta Kematian', 'Dokumen pencatatan sipil yang menerangkan peristiwa kematian seseorang.', "Peristiwa Penting\nPencatatan Sipil", 'Jumlah', 'Dokumen']],
            [['Cakupan Kepemilikan Akta Kematian', 'Persentase kematian yang tercatat dan diterbitkan aktanya.', '(Akta kematian terbit / Jumlah kematian) × 100', 'Persentase', 'Persen']]],
        ['Survei Kepuasan Masyarakat terhadap Layanan Publik', 'SETDA', 2026, 'Pemerintahan Umum', 'survei', 'Kepala Bagian Organisasi',
            [['Unsur Pelayanan', 'Faktor atau aspek yang dijadikan ukuran penilaian kepuasan masyarakat.', "Persyaratan\nProsedur\nWaktu Pelayanan\nBiaya/Tarif\nPerilaku Pelaksana", 'Skor', 'Skala 1-4'],
                ['Responden', 'Penerima layanan publik yang dipilih secara acak untuk diwawancarai.', "Penerima Layanan\nSampel Acak", 'Jumlah', 'Orang']],
            [['Indeks Kepuasan Masyarakat', 'Data dan informasi tentang tingkat kepuasan masyarakat yang diperoleh dari hasil pengukuran secara kuantitatif dan kualitatif atas pendapat masyarakat.', 'Rata-rata tertimbang nilai unsur × 25', 'Indeks', 'Indeks']]],
        ['Kompilasi Data Pendidikan Dasar Tahun Ajaran 2025/2026', 'DISDIKBUD', 2026, 'Pendidikan', 'kompilasi', 'Kepala Bidang Pembinaan Sekolah Dasar',
            [['Jumlah Murid', 'Peserta didik yang terdaftar dan aktif mengikuti pembelajaran pada satuan pendidikan.', "Peserta Didik\nDapodik", 'Jumlah', 'Siswa'],
                ['Jumlah Guru', 'Pendidik profesional yang mengajar pada satuan pendidikan.', "Pendidik\nGuru Tetap\nGuru Honorer", 'Jumlah', 'Orang'],
                ['Jumlah Rombongan Belajar', 'Kelompok peserta didik yang terdaftar pada satu kelas.', "Rombel\nKelas", 'Jumlah', 'Rombel']],
            [['Angka Partisipasi Murni SD', 'Proporsi anak usia 7-12 tahun yang bersekolah di SD/MI terhadap penduduk usia 7-12 tahun.', '(Murid SD usia 7-12 / Penduduk usia 7-12) × 100', 'Persentase', 'Persen'],
                ['Rasio Guru-Murid', 'Perbandingan jumlah murid terhadap jumlah guru.', 'Jumlah murid / Jumlah guru', 'Rasio', 'Murid per guru']]],
        ['Kompilasi Data Kesehatan Ibu dan Anak', 'DINKES', 2026, 'Kesehatan', 'kompilasi', 'Kepala Bidang Kesehatan Masyarakat',
            [['Balita Stunting', 'Anak usia di bawah lima tahun dengan tinggi badan menurut umur kurang dari -2 standar deviasi.', "Stunting\nTB/U\nStandar WHO", 'Jumlah', 'Anak'],
                ['Imunisasi Dasar Lengkap', 'Bayi usia 0-11 bulan yang telah mendapat seluruh imunisasi dasar.', "HB0\nBCG\nPolio\nDPT-HB-Hib\nCampak-Rubela", 'Jumlah', 'Bayi'],
                ['Persalinan di Fasyankes', 'Ibu bersalin yang ditolong tenaga kesehatan di fasilitas pelayanan kesehatan.', "Persalinan\nFasyankes", 'Jumlah', 'Orang']],
            [['Prevalensi Stunting', 'Persentase balita stunting terhadap seluruh balita yang diukur.', '(Balita stunting / Balita diukur) × 100', 'Persentase', 'Persen'],
                ['Cakupan IDL', 'Persentase bayi mendapat imunisasi dasar lengkap.', '(Bayi IDL / Sasaran bayi) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Standar Pelayanan Minimal RSUD', 'RSUD', 2026, 'Kesehatan', 'kompilasi', 'Kepala Bidang Pelayanan Medis',
            [['Hari Perawatan', 'Jumlah hari pasien dirawat inap dalam periode tertentu.', "Rawat Inap\nHari Rawat", 'Jumlah', 'Hari'],
                ['Tempat Tidur Tersedia', 'Jumlah tempat tidur rawat inap yang siap digunakan.', "Tempat Tidur\nKapasitas", 'Jumlah', 'Unit']],
            [['Bed Occupancy Rate', 'Persentase pemakaian tempat tidur pada satuan waktu tertentu.', '(Hari perawatan / (TT × hari)) × 100', 'Persentase', 'Persen']]],
        ['Pendataan Usaha Mikro, Kecil dan Menengah', 'DISKOPUMDAG', 2025, 'Industri, Perdagangan, Koperasi, UKM dan Perizinan', 'survei', 'Kepala Bidang Usaha Mikro',
            [['Skala Usaha', 'Penggolongan usaha berdasarkan modal usaha dan hasil penjualan tahunan.', "Mikro\nKecil\nMenengah", 'Kategori', '-'],
                ['Lapangan Usaha', 'Bidang kegiatan usaha menurut KBLI.', "KBLI 2020\nKategori Usaha", 'Kategori', '-'],
                ['Tenaga Kerja UMKM', 'Jumlah orang yang bekerja pada unit usaha.', "Pekerja Dibayar\nPekerja Keluarga", 'Jumlah', 'Orang']],
            [['Pertumbuhan Jumlah UMKM', 'Persentase perubahan jumlah UMKM dibanding tahun sebelumnya.', '((UMKM t − UMKM t-1) / UMKM t-1) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Produksi Rumput Laut', 'DISKAN', 2025, 'Kelautan dan Perikanan', 'kompilasi', 'Kepala Bidang Perikanan Budidaya',
            [['Jenis Rumput Laut', 'Spesies rumput laut yang dibudidayakan.', "Eucheuma cottonii\nGracilaria sp.", 'Kategori', '-'],
                ['Produksi Basah', 'Berat hasil panen rumput laut sebelum dikeringkan.', "Panen\nBerat Basah", 'Berat', 'Ton'],
                ['Luas Area Budidaya', 'Luas perairan/tambak yang digunakan untuk budidaya.', "Area Budidaya\nTambak\nPerairan", 'Luas', 'Hektare']],
            [['Produktivitas Rumput Laut', 'Rata-rata produksi per hektare area budidaya.', 'Produksi / Luas area', 'Rasio', 'Ton per hektare']]],
        ['Kompilasi Data Luas Panen dan Produksi Padi', 'DISPERTAN', 2025, 'Pertanian', 'kompilasi', 'Kepala Bidang Tanaman Pangan',
            [['Luas Panen', 'Luas tanaman padi yang dipungut hasilnya.', "Panen\nLuas Tanam", 'Luas', 'Hektare'],
                ['Produksi Gabah Kering Giling', 'Hasil panen padi dalam bentuk gabah kering giling.', "GKG\nProduksi", 'Berat', 'Ton']],
            [['Produktivitas Padi', 'Hasil per satuan luas panen.', 'Produksi GKG / Luas panen', 'Rasio', 'Kuintal per hektare']]],
        ['Kompilasi Data Kawasan Kumuh dan Sanitasi', 'PERKIMTAN', 2026, 'Pembangunan', 'kompilasi', 'Kepala Bidang Kawasan Permukiman',
            [['Luas Kawasan Kumuh', 'Luas kawasan permukiman yang ditetapkan kumuh oleh Bupati.', "Kawasan Kumuh\nSK Kumuh", 'Luas', 'Hektare'],
                ['Akses Sanitasi Layak', 'Rumah tangga yang memiliki fasilitas buang air besar sendiri/bersama dengan kloset leher angsa dan tangki septik.', "Sanitasi Layak\nTangki Septik", 'Jumlah', 'Rumah Tangga']],
            [['Persentase Kawasan Kumuh Tertangani', 'Perbandingan kawasan kumuh tertangani terhadap total kawasan kumuh.', '(Luas tertangani / Luas kumuh) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Konflik, Sengketa dan Perkara Pertanahan', 'PERKIMTAN', 2026, 'Pembangunan', 'kompilasi', 'Kepala Bidang Pertanahan',
            [['Kasus Pertanahan', 'Sengketa, konflik atau perkara pertanahan yang dilaporkan.', "Sengketa\nKonflik\nPerkara", 'Jumlah', 'Kasus']],
            [['Persentase Penyelesaian Kasus Pertanahan', 'Kasus pertanahan yang diselesaikan terhadap kasus dilaporkan.', '(Kasus selesai / Kasus dilaporkan) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Kondisi Jalan Kabupaten', 'DPUTR', 2025, 'Pekerjaan Umum', 'kompilasi', 'Kepala Bidang Bina Marga',
            [['Kondisi Jalan', 'Keadaan permukaan jalan berdasarkan survei IRI/visual.', "Baik\nSedang\nRusak Ringan\nRusak Berat", 'Panjang', 'Km'],
                ['Jenis Permukaan', 'Bahan lapis permukaan jalan.', "Aspal\nBeton\nKerikil\nTanah", 'Kategori', '-']],
            [['Persentase Jalan Kondisi Mantap', 'Proporsi jalan baik dan sedang terhadap total panjang jalan kabupaten.', '((Baik + Sedang) / Total) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Timbulan dan Pengelolaan Sampah', 'DLH', 2026, 'Lingkungan Hidup', 'kompilasi', 'Kepala Bidang Pengelolaan Sampah',
            [['Timbulan Sampah', 'Volume sampah yang dihasilkan per hari.', "Sampah Rumah Tangga\nSampah Sejenis RT", 'Berat', 'Ton/hari'],
                ['Sampah Terkelola', 'Sampah yang dikurangi dan ditangani.', "Pengurangan\nPenanganan\nTPA", 'Berat', 'Ton/hari']],
            [['Persentase Sampah Terkelola', 'Perbandingan sampah terkelola terhadap timbulan.', '(Sampah terkelola / Timbulan) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Kinerja Sekretariat Daerah', 'SETDA', 2026, 'Pembangunan', 'kompilasi', 'Kepala Bagian Perencanaan dan Keuangan',
            [['Sasaran Strategis', 'Kondisi yang ingin dicapai dalam periode Renstra.', "Renstra\nSasaran", 'Kategori', '-']],
            [['Persentase Capaian Kinerja', 'Rata-rata capaian indikator kinerja utama.', '(Realisasi / Target) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Pendapatan Asli Daerah', 'BAPENDA', 2026, 'Keuangan', 'kompilasi', 'Kepala Bidang Perencanaan dan Pengembangan Pendapatan',
            [['Jenis Pajak Daerah', 'Klasifikasi pajak daerah sesuai UU HKPD.', "PBB-P2\nBPHTB\nPBJT\nPajak MBLB", 'Kategori', '-'],
                ['Realisasi Penerimaan', 'Penerimaan yang telah masuk ke kas daerah.', "Kas Daerah\nRealisasi", 'Nilai', 'Rupiah']],
            [['Rasio PAD terhadap Pendapatan Daerah', 'Kemandirian fiskal daerah.', '(PAD / Total pendapatan) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Aset Daerah', 'BKAD', 2025, 'Keuangan', 'kompilasi', 'Kepala Bidang Aset',
            [['Golongan Aset', 'Penggolongan barang milik daerah sesuai Kartu Inventaris Barang.', "KIB A\nKIB B\nKIB C\nKIB D\nKIB E\nKIB F", 'Kategori', '-']],
            [['Persentase Aset dalam Kondisi Baik', 'Harta total yang disajikan bersama kewajiban di neraca dalam bentuk stok pada suatu waktu tertentu, dibandingkan kondisi baik.', '(Aset baik / Total aset) × 100', 'Persentase', 'Persen']]],
        ['Pendataan Kejadian Bencana Daerah', 'BPBD', 2026, 'Ketenteraman, Ketertiban Umum dan Perlindungan Masyarakat', 'kompilasi', 'Kepala Pelaksana BPBD',
            [['Jenis Bencana', 'Klasifikasi kejadian bencana alam dan non-alam.', "Banjir\nLongsor\nPuting Beliung\nAbrasi", 'Kategori', '-'],
                ['Korban Terdampak', 'Penduduk yang terdampak langsung kejadian bencana.', "Mengungsi\nLuka\nMeninggal", 'Jumlah', 'Jiwa']],
            [['Indeks Risiko Bencana', 'Ukuran tingkat risiko bencana daerah versi BNPB.', 'Bahaya × Kerentanan / Kapasitas', 'Indeks', 'Indeks']]],
        ['Survei Kunjungan Wisatawan', 'DISPORAPAR', 2025, 'Pariwisata', 'survei', 'Kepala Bidang Destinasi Pariwisata',
            [['Asal Wisatawan', 'Daerah atau negara asal wisatawan.', "Nusantara\nMancanegara", 'Kategori', '-'],
                ['Lama Tinggal', 'Rata-rata malam yang dihabiskan wisatawan.', 'Lama Menginap', 'Waktu', 'Malam']],
            [['Rata-rata Pengeluaran Wisatawan', 'Belanja rata-rata wisatawan per kunjungan.', 'Total pengeluaran / Jumlah wisatawan', 'Nilai', 'Rupiah']]],
        ['Kompilasi Data Ketersediaan dan Konsumsi Pangan', 'DKP', 2025, 'Pangan', 'kompilasi', 'Kepala Bidang Ketersediaan dan Kerawanan Pangan',
            [['Konsumsi Energi', 'Asupan energi per kapita per hari.', "Kalori\nAKG", 'Energi', 'kkal/kap/hari']],
            [['Skor Pola Pangan Harapan', 'Komposisi kelompok pangan utama yang dikonsumsi.', 'Σ (Kontribusi energi kelompok × bobot)', 'Skor', 'Skor']]],
        ['Kompilasi Data Indeks SPBE', 'DISKOMINFO', 2026, 'Komunikasi dan Informatika', 'kompilasi', 'Kepala Bidang Aplikasi Informatika',
            [['Domain SPBE', 'Ruang lingkup evaluasi sistem pemerintahan berbasis elektronik.', "Kebijakan\nTata Kelola\nManajemen\nLayanan", 'Kategori', '-']],
            [['Indeks SPBE', 'Nilai kematangan penerapan SPBE.', 'Rata-rata tertimbang nilai domain', 'Indeks', 'Skala 1-5']]],
        ['Penyusunan Indeks Pembangunan Statistik Sektoral', 'DISKOMINFO', 2026, 'Statistik', 'studi', 'Kepala Bidang Statistik',
            [['Aspek EPSS', 'Aspek evaluasi penyelenggaraan statistik sektoral.', "Prinsip SDI\nKualitas Data\nProses Bisnis\nKelembagaan", 'Kategori', '-']],
            [['Indeks Pembangunan Statistik', 'Nilai hasil Evaluasi Penyelenggaraan Statistik Sektoral oleh BPS.', 'Rata-rata tertimbang aspek EPSS', 'Indeks', 'Skala 1-5']]],
        ['Kompilasi Data Kemiskinan Daerah', 'BAPPELITBANGDA', 2025, 'Perencanaan Pembangunan', 'kompilasi', 'Kepala Bidang Pemerintahan dan Pembangunan Manusia',
            [['Garis Kemiskinan', 'Nilai pengeluaran minimum kebutuhan makanan dan non makanan.', "GKM\nGKNM", 'Nilai', 'Rupiah/kapita/bulan']],
            [['Persentase Penduduk Miskin', 'Penduduk dengan pengeluaran per kapita di bawah garis kemiskinan.', '(Penduduk miskin / Total penduduk) × 100', 'Persentase', 'Persen'],
                ['Indeks Kedalaman Kemiskinan (P1)', 'Rata-rata kesenjangan pengeluaran penduduk miskin terhadap garis kemiskinan.', 'Formula Foster-Greer-Thorbecke α=1', 'Indeks', 'Indeks']]],
        ['Pendataan Penyandang Masalah Kesejahteraan Sosial', 'DINSOS', 2025, 'Sosial', 'survei', 'Kepala Bidang Rehabilitasi Sosial',
            [['Jenis PMKS', 'Kategori penyandang masalah kesejahteraan sosial.', "Disabilitas\nLansia Terlantar\nAnak Terlantar\nFakir Miskin", 'Kategori', '-']],
            [['Persentase PMKS Tertangani', 'PMKS yang memperoleh layanan rehabilitasi atau bantuan.', '(PMKS tertangani / Total PMKS) × 100', 'Persentase', 'Persen']]],
        ['Kompilasi Data Profil Desa', 'DPMD', 2026, 'Pemberdayaan Masyarakat Desa', 'kompilasi', 'Kepala Bidang Pemerintahan Desa',
            [['Status IDM', 'Klasifikasi desa berdasarkan Indeks Desa Membangun.', "Mandiri\nMaju\nBerkembang\nTertinggal", 'Kategori', '-'],
                ['Dana Desa', 'Dana APBN yang diperuntukkan bagi desa.', "Pagu\nRealisasi", 'Nilai', 'Rupiah']],
            [['Indeks Desa Membangun', 'Indeks komposit ketahanan sosial, ekonomi dan ekologi desa.', '(IKS + IKE + IKL) / 3', 'Indeks', 'Indeks']]],
    ];

    public function run(): void
    {
        $orgs = Organization::pluck('id', 'short');
        mt_srand(77);
        foreach (self::ACTIVITIES as $i => [$title, $org, $year, $sector, $method, $pic, $vars, $inds]) {
            $date = Carbon::create($year === 2026 ? 2026 : 2025, mt_rand(2, 11), mt_rand(1, 28), 9);
            $a = Activity::create([
                'title' => $title.' Kabupaten Pangkajene dan Kepulauan',
                'organization_id' => $orgs[$org],
                'year' => $year,
                'stat_type' => $method === 'studi' ? 'khusus' : 'sektoral',
                'sector_label' => $sector,
                'method' => $method,
                'pic' => $pic,
                'frequency' => $i % 4 === 0 ? 'semesteran' : 'tahunan',
                'coverage' => 'Kabupaten Pangkajene dan Kepulauan (13 kecamatan)',
                'background' => 'Kegiatan ini diselenggarakan untuk memenuhi kebutuhan data sektoral sebagai dasar perencanaan, pemantauan dan evaluasi pembangunan daerah, sejalan dengan Peraturan Presiden Nomor 39 Tahun 2019 tentang Satu Data Indonesia.',
                'purpose' => 'Menyediakan data '.mb_strtolower(str_replace(['Kompilasi Data ', 'Pendataan ', 'Survei ', 'Penyusunan '], '', $title)).' yang akurat, mutakhir, terpadu dan dapat dipertanggungjawabkan.',
                'romantik_code' => $method === 'survei' ? '7310.'.str_pad((string) (100 + $i), 4, '0', STR_PAD_LEFT).'.'.$year : null,
                'views' => mt_rand(30, 900),
            ]);
            $a->timestamps = false;
            $a->created_at = $date;
            $a->updated_at = $date->copy()->addDays(mt_rand(0, 40));
            $a->save();
            foreach ($vars as [$name, $def, $concept, $measure, $unit]) {
                $a->variables()->create(['name' => $name, 'definition' => $def, 'concept' => $concept, 'measure' => $measure, 'unit' => $unit,
                    'data_type' => $measure === 'Kategori' ? 'kategorik' : 'numerik', 'created_at' => $a->updated_at, 'updated_at' => $a->updated_at]);
            }
            foreach ($inds as [$name, $def, $formula, $measure, $unit]) {
                $a->indicators()->create(['name' => $name, 'definition' => $def, 'formula' => $formula, 'measure' => $measure, 'unit' => $unit,
                    'concept' => $name, 'interpretation' => 'Semakin tinggi nilai menunjukkan capaian yang semakin baik, kecuali untuk indikator yang bersifat negatif.',
                    'level' => 'outcome', 'created_at' => $a->updated_at, 'updated_at' => $a->updated_at]);
            }
        }
    }
}
