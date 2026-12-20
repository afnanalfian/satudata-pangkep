<?php

namespace Database\Seeders;

use App\Models\Dataset;
use App\Models\Organization;
use App\Models\Sector;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Dataset contoh (data dummy, bukan angka resmi). Format spesifikasi:
 * [judul, OPD, sektor, flag (P=prioritas, S=SDGs, M=SPM), satuan, rincian, nilai dasar, pertumbuhan/tahun, grafik]
 * Rincian: kec | kecp (persen per kecamatan) | total | totalp | jk | array label => bobot
 */
class DatasetSeeder extends Seeder
{
    protected array $orgs = [];

    protected array $sectors = [];

    protected array $codes = [];

    public const SPECS = [
        // Kependudukan & tenaga kerja
        ['Jumlah Penduduk Menurut Kecamatan', 'DISDUKCAPIL', 'KPD', 'PS', 'Jiwa', 'kec', 352000, 0.011, 'bar'],
        ['Jumlah Penduduk Menurut Jenis Kelamin', 'DISDUKCAPIL', 'KPD', 'P', 'Jiwa', 'jk', 352000, 0.011, 'donut'],
        ['Jumlah Penduduk Wajib KTP-el', 'DISDUKCAPIL', 'KPD', 'P', 'Jiwa', 'kec', 254000, 0.014, 'bar'],
        ['Persentase Kepemilikan Akta Kelahiran Anak 0-18 Tahun', 'DISDUKCAPIL', 'KPD', 'PSM', '%', 'kecp', 91.5, 0.008, 'bar'],
        ['Jumlah Kartu Keluarga Diterbitkan', 'DISDUKCAPIL', 'KPD', '', 'Dokumen', 'kec', 11800, 0.03, 'bar'],
        ['Jumlah Kepemilikan Akta Kematian', 'DISDUKCAPIL', 'KPD', 'P', 'Dokumen', 'kec', 1650, 0.05, 'bar'],
        ['Kepadatan Penduduk Menurut Kecamatan', 'DISDUKCAPIL', 'KPD', '', 'Jiwa/km²', ['Pangkajene' => 1200, 'Minasatene' => 490, 'Balocci' => 125, 'Tondong Tallasa' => 92, 'Bungoro' => 470, 'Labakkang' => 495, "Ma'rang" => 440, 'Segeri' => 320, 'Mandalle' => 375, 'Liukang Tangaya' => 165, 'Liukang Kalmas' => 155, 'Liukang Tupabbiring' => 330, 'Liukang Tupabbiring Utara' => 310], 1, 0.011, 'hbar'],
        ['Tingkat Pengangguran Terbuka', 'DISNAKER', 'KPD', 'PS', '%', 'totalp', 5.4, -0.04, 'line'],
        ['Jumlah Pencari Kerja Terdaftar (AK/I)', 'DISNAKER', 'KPD', 'P', 'Orang', 'jk', 3100, -0.02, 'bar'],
        ['Jumlah Penempatan Tenaga Kerja', 'DISNAKER', 'KPD', '', 'Orang', ['Antar Kerja Lokal' => 0.62, 'Antar Kerja Antar Daerah' => 0.27, 'Antar Kerja Antar Negara' => 0.11], 1240, 0.06, 'bar'],
        ['Jumlah Perusahaan Wajib Lapor Ketenagakerjaan', 'DISNAKER', 'KPD', '', 'Perusahaan', 'total', 214, 0.04, 'line'],
        // Pendidikan
        ['Jumlah Sekolah Menurut Jenjang', 'DISDIKBUD', 'PDK', 'PM', 'Unit', ['PAUD/TK' => 0.36, 'SD' => 0.43, 'SMP' => 0.14, 'SMA/SMK' => 0.07], 760, 0.008, 'bar'],
        ['Jumlah Murid SD Menurut Kecamatan', 'DISDIKBUD', 'PDK', 'P', 'Siswa', 'kec', 38200, 0.006, 'bar'],
        ['Jumlah Murid SMP Menurut Kecamatan', 'DISDIKBUD', 'PDK', 'P', 'Siswa', 'kec', 15800, 0.009, 'bar'],
        ['Jumlah Guru Menurut Jenjang Pendidikan', 'DISDIKBUD', 'PDK', 'P', 'Orang', ['PAUD/TK' => 0.18, 'SD' => 0.55, 'SMP' => 0.27], 4900, 0.012, 'bar'],
        ['Angka Partisipasi Murni (APM) SD/MI', 'DISDIKBUD', 'PDK', 'PSM', '%', 'totalp', 97.1, 0.002, 'line'],
        ['Angka Partisipasi Murni (APM) SMP/MTs', 'DISDIKBUD', 'PDK', 'PSM', '%', 'totalp', 79.4, 0.008, 'line'],
        ['Angka Putus Sekolah Menurut Jenjang', 'DISDIKBUD', 'PDK', 'PS', '%', ['SD' => 0.18, 'SMP' => 0.62], 1, -0.07, 'bar'],
        ['Rasio Guru dan Murid Sekolah Dasar', 'DISDIKBUD', 'PDK', '', 'Rasio', 'totalp', 15.2, -0.01, 'line'],
        ['Jumlah Cagar Budaya dan Situs Bersejarah', 'DISDIKBUD', 'PDK', '', 'Situs', ['Situs Prasejarah (Leang)' => 0.58, 'Bangunan' => 0.18, 'Makam Kuno' => 0.24], 96, 0.03, 'donut'],
        ['Jumlah Perpustakaan Desa dan Sekolah', 'DISPUSIP', 'PDK', '', 'Unit', 'kec', 210, 0.05, 'bar'],
        ['Jumlah Kunjungan Perpustakaan Daerah', 'DISPUSIP', 'PDK', '', 'Kunjungan', 'total', 18400, 0.09, 'line'],
        ['Indeks Pembangunan Literasi Masyarakat', 'DISPUSIP', 'PDK', 'P', 'Indeks', 'totalp', 58.2, 0.025, 'line'],
        ['Jumlah Arsip Statis yang Dikelola', 'DISPUSIP', 'PEM', '', 'Berkas', 'total', 5300, 0.08, 'line'],
        // Kesehatan
        ['Jumlah Fasilitas Kesehatan Menurut Jenis', 'DINKES', 'KES', 'PM', 'Unit', ['Rumah Sakit' => 0.01, 'Puskesmas' => 0.07, 'Puskesmas Pembantu' => 0.21, 'Posyandu' => 0.61, 'Klinik Pratama' => 0.04, 'Apotek' => 0.06], 590, 0.01, 'hbar'],
        ['Jumlah Tenaga Kesehatan Menurut Profesi', 'DINKES', 'KES', 'P', 'Orang', ['Dokter Umum' => 0.07, 'Dokter Gigi' => 0.02, 'Perawat' => 0.42, 'Bidan' => 0.33, 'Farmasi' => 0.06, 'Gizi' => 0.04, 'Kesehatan Masyarakat' => 0.06], 1650, 0.03, 'hbar'],
        ['Prevalensi Balita Stunting', 'DINKES', 'KES', 'PSM', '%', 'kecp', 19.8, -0.09, 'bar'],
        ['Cakupan Imunisasi Dasar Lengkap', 'DINKES', 'KES', 'PSM', '%', 'kecp', 88.0, 0.012, 'bar'],
        ['Angka Kematian Ibu', 'DINKES', 'KES', 'PSM', 'Kasus', 'total', 9, -0.1, 'line'],
        ['Angka Kematian Bayi', 'DINKES', 'KES', 'PSM', 'Kasus', 'total', 46, -0.08, 'line'],
        ['Jumlah Kasus Demam Berdarah Dengue', 'DINKES', 'KES', 'S', 'Kasus', 'kec', 160, -0.03, 'bar'],
        ['Jumlah Kasus Tuberkulosis Ditemukan', 'DINKES', 'KES', 'PSM', 'Kasus', 'kec', 610, 0.05, 'bar'],
        ['Persentase Persalinan di Fasilitas Kesehatan', 'DINKES', 'KES', 'PSM', '%', 'kecp', 92.0, 0.01, 'bar'],
        ['Kepesertaan Jaminan Kesehatan Nasional', 'DINKES', 'KES', 'PS', '%', 'totalp', 93.5, 0.012, 'line'],
        ['Jumlah Kunjungan Pasien Rawat Jalan RSUD', 'RSUD', 'KES', '', 'Kunjungan', ['Poli Umum' => 0.22, 'Poli Anak' => 0.14, 'Poli Penyakit Dalam' => 0.21, 'Poli Kandungan' => 0.13, 'Poli Bedah' => 0.12, 'Poli Gigi' => 0.08, 'Lainnya' => 0.10], 78000, 0.05, 'hbar'],
        ['Bed Occupancy Rate (BOR) RSUD', 'RSUD', 'KES', '', '%', 'totalp', 66.0, 0.015, 'line'],
        // Sosial
        ['Jumlah Penerima Program Keluarga Harapan', 'DINSOS', 'SOS', 'PS', 'KPM', 'kec', 14900, -0.02, 'bar'],
        ['Jumlah Penerima Bantuan Pangan Non Tunai', 'DINSOS', 'SOS', 'P', 'KPM', 'kec', 23400, -0.01, 'bar'],
        ['Jumlah Penyandang Disabilitas Terdata', 'DINSOS', 'SOS', 'PM', 'Orang', ['Fisik' => 0.42, 'Sensorik' => 0.21, 'Intelektual' => 0.17, 'Mental' => 0.12, 'Ganda' => 0.08], 2300, 0.03, 'donut'],
        ['Jumlah Rumah Tidak Layak Huni Direhabilitasi', 'DINSOS', 'SOS', 'M', 'Unit', 'kec', 180, 0.07, 'bar'],
        ['Jumlah Desa Menurut Status IDM', 'DPMD', 'SOS', 'P', 'Desa', ['Mandiri' => 0.08, 'Maju' => 0.34, 'Berkembang' => 0.47, 'Tertinggal' => 0.11], 65, 0, 'donut'],
        ['Realisasi Dana Desa', 'DPMD', 'SOS', 'P', 'Rupiah', 'kec', 68500000000, 0.025, 'bar'],
        ['Jumlah BUMDes Aktif', 'DPMD', 'SOS', '', 'Unit', 'kec', 58, 0.06, 'bar'],
        ['Jumlah Kasus Kekerasan terhadap Perempuan dan Anak', 'DPPKBP3A', 'SOS', 'PS', 'Kasus', ['Kekerasan Fisik' => 0.34, 'Kekerasan Psikis' => 0.22, 'Kekerasan Seksual' => 0.31, 'Penelantaran' => 0.13], 92, -0.03, 'bar'],
        ['Jumlah Peserta KB Aktif Menurut Metode', 'DPPKBP3A', 'SOS', 'S', 'Akseptor', ['Suntik' => 0.48, 'Pil' => 0.2, 'Implan' => 0.15, 'IUD' => 0.07, 'Kondom' => 0.04, 'MOW/MOP' => 0.06], 46800, 0.01, 'donut'],
        ['Indeks Pembangunan Gender', 'DPPKBP3A', 'SOS', 'PS', 'Indeks', 'totalp', 88.6, 0.004, 'line'],
        // Ekonomi & pariwisata
        ['Jumlah Koperasi Aktif', 'DISKOPUMDAG', 'EKO', 'P', 'Unit', 'kec', 158, 0.02, 'bar'],
        ['Jumlah Usaha Mikro, Kecil dan Menengah', 'DISKOPUMDAG', 'EKO', 'PS', 'Unit', 'kec', 21800, 0.06, 'bar'],
        ['Jumlah Pasar Rakyat Menurut Kondisi', 'DISKOPUMDAG', 'EKO', '', 'Unit', ['Baik' => 0.55, 'Rusak Ringan' => 0.32, 'Rusak Berat' => 0.13], 22, 0.02, 'donut'],
        ['Jumlah Industri Kecil Menengah', 'DISKOPUMDAG', 'EKO', '', 'Unit', ['Pangan' => 0.44, 'Sandang' => 0.1, 'Kerajinan' => 0.21, 'Logam & Elektronika' => 0.08, 'Kimia & Bahan Bangunan' => 0.17], 3400, 0.04, 'hbar'],
        ['Realisasi Investasi PMA dan PMDN', 'DPMPTSP', 'EKO', 'P', 'Rupiah', ['PMDN' => 0.68, 'PMA' => 0.32], 1150000000000, 0.08, 'bar'],
        ['Jumlah Izin Usaha Terbit Melalui OSS', 'DPMPTSP', 'EKO', 'P', 'Izin', ['Mikro' => 0.82, 'Kecil' => 0.12, 'Menengah' => 0.04, 'Besar' => 0.02], 5200, 0.12, 'bar'],
        ['Jumlah Kunjungan Wisatawan', 'DISPORAPAR', 'EKO', 'PS', 'Orang', ['Wisatawan Nusantara' => 0.96, 'Wisatawan Mancanegara' => 0.04], 412000, 0.11, 'line'],
        ['Jumlah Daya Tarik Wisata Menurut Jenis', 'DISPORAPAR', 'EKO', '', 'Lokasi', ['Alam' => 0.52, 'Bahari' => 0.27, 'Budaya & Sejarah' => 0.14, 'Buatan' => 0.07], 74, 0.04, 'donut'],
        ['Jumlah Atlet Berprestasi', 'DISPORAPAR', 'PDK', '', 'Orang', 'jk', 128, 0.05, 'bar'],
        // Pertanian, perikanan, pangan
        ['Luas Panen dan Produksi Padi', 'DISPERTAN', 'PTN', 'PS', 'Ton', 'kec', 178000, 0.018, 'bar'],
        ['Produksi Jagung Menurut Kecamatan', 'DISPERTAN', 'PTN', 'P', 'Ton', 'kec', 23400, 0.03, 'bar'],
        ['Populasi Ternak Menurut Jenis', 'DISPERTAN', 'PTN', '', 'Ekor', ['Sapi' => 0.07, 'Kambing' => 0.05, 'Kerbau' => 0.01, 'Ayam Buras' => 0.55, 'Ayam Ras' => 0.24, 'Itik' => 0.08], 920000, 0.03, 'hbar'],
        ['Produksi Rumput Laut', 'DISKAN', 'PTN', 'PS', 'Ton', ['Labakkang' => 0.24, "Ma'rang" => 0.19, 'Segeri' => 0.14, 'Mandalle' => 0.08, 'Bungoro' => 0.08, 'Liukang Tupabbiring' => 0.11, 'Liukang Tupabbiring Utara' => 0.09, 'Liukang Kalmas' => 0.04, 'Liukang Tangaya' => 0.03], 312000, 0.05, 'hbar'],
        ['Produksi Perikanan Tangkap', 'DISKAN', 'PTN', 'P', 'Ton', 'kec', 41200, 0.02, 'bar'],
        ['Produksi Perikanan Budidaya Tambak', 'DISKAN', 'PTN', 'P', 'Ton', ['Udang Vaname' => 0.22, 'Bandeng' => 0.48, 'Udang Windu' => 0.1, 'Kepiting' => 0.05, 'Lainnya' => 0.15], 38600, 0.04, 'bar'],
        ['Jumlah Nelayan dan Pembudidaya Ikan', 'DISKAN', 'PTN', '', 'Orang', ['Nelayan Tangkap' => 0.58, 'Pembudidaya' => 0.42], 26800, 0.015, 'bar'],
        ['Skor Pola Pangan Harapan', 'DKP', 'PTN', 'PS', 'Skor', 'totalp', 84.2, 0.01, 'line'],
        ['Konsumsi Pangan per Kapita', 'DKP', 'PTN', '', 'kkal/kap/hari', 'totalp', 2050, 0.005, 'line'],
        ['Jumlah Desa Rawan Pangan', 'DKP', 'PTN', 'PS', 'Desa', 'total', 9, -0.12, 'line'],
        // Infrastruktur & lingkungan
        ['Panjang Jalan Kabupaten Menurut Kondisi', 'DPUTR', 'INF', 'PM', 'Km', ['Baik' => 0.52, 'Sedang' => 0.23, 'Rusak Ringan' => 0.14, 'Rusak Berat' => 0.11], 742, 0.01, 'bar'],
        ['Persentase Rumah Tangga Akses Air Minum Layak', 'DPUTR', 'INF', 'PSM', '%', 'kecp', 86.0, 0.015, 'bar'],
        ['Jumlah Jembatan Menurut Kondisi', 'DPUTR', 'INF', '', 'Unit', ['Baik' => 0.64, 'Sedang' => 0.22, 'Rusak' => 0.14], 238, 0.01, 'donut'],
        ['Luas Kawasan Kumuh yang Tertangani', 'PERKIMTAN', 'INF', 'PS', 'Ha', 'total', 18.5, 0.15, 'line'],
        ['Jumlah Rumah Tangga Terlayani Akses Sanitasi Layak', 'PERKIMTAN', 'INF', 'PSM', 'Rumah Tangga', 'kec', 71800, 0.03, 'bar'],
        ['Jumlah Bidang Tanah Pemda Bersertifikat', 'PERKIMTAN', 'PEM', 'P', 'Bidang', 'total', 92, 0.18, 'line'],
        ['Volume Timbulan Sampah Harian', 'DLH', 'INF', 'PS', 'Ton/hari', 'kec', 168, 0.025, 'bar'],
        ['Persentase Sampah Terkelola', 'DLH', 'INF', 'PS', '%', 'totalp', 61.0, 0.05, 'line'],
        ['Jumlah Bank Sampah Aktif', 'DLH', 'INF', '', 'Unit', 'kec', 44, 0.12, 'bar'],
        ['Indeks Kualitas Lingkungan Hidup', 'DLH', 'INF', 'PS', 'Indeks', 'totalp', 68.4, 0.01, 'line'],
        // Pemerintahan & keuangan
        ['Jumlah Aparatur Sipil Negara Menurut Golongan', 'BKPSDM', 'PEM', 'P', 'Orang', ['Golongan I' => 0.02, 'Golongan II' => 0.18, 'Golongan III' => 0.56, 'Golongan IV' => 0.17, 'PPPK' => 0.07], 7300, 0.02, 'bar'],
        ['Jumlah ASN Menurut Jenis Kelamin', 'BKPSDM', 'PEM', '', 'Orang', 'jk', 7300, 0.02, 'donut'],
        ['Indeks Profesionalitas ASN', 'BKPSDM', 'PEM', 'P', 'Indeks', 'totalp', 66.0, 0.03, 'line'],
        ['Realisasi Pendapatan Asli Daerah', 'BAPENDA', 'PEM', 'P', 'Rupiah', ['Pajak Daerah' => 0.62, 'Retribusi Daerah' => 0.11, 'Hasil Pengelolaan Kekayaan' => 0.05, 'Lain-lain PAD Sah' => 0.22], 214000000000, 0.07, 'bar'],
        ['Realisasi Pajak Daerah Menurut Jenis', 'BAPENDA', 'PEM', '', 'Rupiah', ['PBB-P2' => 0.18, 'BPHTB' => 0.14, 'Pajak Mineral Bukan Logam' => 0.31, 'PBJT Listrik' => 0.24, 'Pajak Restoran & Hotel' => 0.07, 'Lainnya' => 0.06], 132000000000, 0.06, 'hbar'],
        ['Realisasi Belanja Daerah Menurut Jenis', 'BKAD', 'PEM', 'P', 'Rupiah', ['Belanja Operasi' => 0.71, 'Belanja Modal' => 0.17, 'Belanja Tidak Terduga' => 0.01, 'Belanja Transfer' => 0.11], 1480000000000, 0.04, 'bar'],
        ['Nilai Aset Tetap Pemerintah Daerah', 'BKAD', 'PEM', '', 'Rupiah', ['Tanah' => 0.31, 'Peralatan & Mesin' => 0.12, 'Gedung & Bangunan' => 0.24, 'Jalan, Irigasi & Jaringan' => 0.31, 'Aset Tetap Lainnya' => 0.02], 3900000000000, 0.035, 'donut'],
        ['Indeks Kepuasan Masyarakat Layanan Publik', 'SETDA', 'PEM', 'P', 'Indeks', 'totalp', 81.5, 0.01, 'line'],
        ['Indeks Reformasi Birokrasi', 'SETDA', 'PEM', 'P', 'Indeks', 'totalp', 62.0, 0.035, 'line'],
        ['Jumlah Produk Hukum Daerah', 'SETDA', 'PEM', '', 'Dokumen', ['Peraturan Daerah' => 0.12, 'Peraturan Bupati' => 0.58, 'Keputusan Bupati' => 0.3], 240, 0.02, 'bar'],
        ['Jumlah Rapat Paripurna dan Perda Disahkan DPRD', 'SETWAN', 'PEM', '', 'Kegiatan', ['Rapat Paripurna' => 0.7, 'Perda Disahkan' => 0.3], 48, 0.01, 'bar'],
        ['Jumlah Temuan Pemeriksaan dan Tindak Lanjut', 'INSPEKTORAT', 'PEM', '', 'Temuan', ['Temuan' => 0.55, 'Telah Ditindaklanjuti' => 0.45], 260, -0.03, 'bar'],
        ['Nilai Indeks SPBE', 'DISKOMINFO', 'PEM', 'P', 'Indeks', 'totalp', 2.4, 0.08, 'line'],
        ['Jumlah Aplikasi Layanan Publik Pemerintah Daerah', 'DISKOMINFO', 'PEM', '', 'Aplikasi', ['Layanan Publik' => 0.45, 'Administrasi Pemerintahan' => 0.55], 64, 0.09, 'bar'],
        ['Jumlah Titik Akses Internet Publik', 'DISKOMINFO', 'INF', 'P', 'Titik', 'kec', 132, 0.14, 'bar'],
        ['Indeks Pembangunan Statistik Sektoral', 'DISKOMINFO', 'PEM', 'P', 'Indeks', 'totalp', 2.1, 0.09, 'line'],
        ['Capaian Indikator Kinerja Utama Daerah', 'BAPPELITBANGDA', 'PEM', 'P', '%', 'totalp', 84.0, 0.015, 'line'],
        ['Indeks Pembangunan Manusia', 'BAPPELITBANGDA', 'PEM', 'PS', 'Indeks', 'totalp', 69.4, 0.008, 'line'],
        ['Persentase Penduduk Miskin', 'BAPPELITBANGDA', 'SOS', 'PS', '%', 'totalp', 14.3, -0.035, 'line'],
        ['Laju Pertumbuhan Ekonomi', 'BAPPELITBANGDA', 'EKO', 'PS', '%', ['Kabupaten Pangkajene dan Kepulauan' => 1], 4.9, 0.02, 'line'],
        // Ketertiban & kebencanaan
        ['Jumlah Kejadian Bencana Menurut Jenis', 'BPBD', 'TRB', 'PSM', 'Kejadian', ['Banjir' => 0.31, 'Angin Puting Beliung' => 0.24, 'Tanah Longsor' => 0.13, 'Abrasi' => 0.17, 'Kebakaran Hutan/Lahan' => 0.15], 72, 0.02, 'bar'],
        ['Jumlah Desa Tangguh Bencana', 'BPBD', 'TRB', 'PM', 'Desa', 'total', 14, 0.12, 'line'],
        ['Jumlah Kejadian Kebakaran', 'SATPOLPP', 'TRB', 'M', 'Kejadian', 'kec', 54, -0.02, 'bar'],
        ['Response Time Pemadam Kebakaran', 'SATPOLPP', 'TRB', 'PM', 'Menit', 'totalp', 17.5, -0.04, 'line'],
        ['Jumlah Penegakan Perda dan Perkada', 'SATPOLPP', 'TRB', '', 'Kasus', ['Teguran' => 0.62, 'Pembinaan' => 0.25, 'Penertiban' => 0.13], 340, 0.03, 'bar'],
        ['Jumlah Ormas Terdaftar', 'KESBANGPOL', 'TRB', '', 'Organisasi', 'total', 186, 0.05, 'line'],
        ['Indeks Demokrasi Daerah', 'KESBANGPOL', 'TRB', 'P', 'Indeks', 'totalp', 76.0, 0.012, 'line'],
        // Kewilayahan & transportasi
        ['Luas Wilayah Menurut Kecamatan', 'BAPPELITBANGDA', 'KWL', 'P', 'Km²', ['Pangkajene' => 37, 'Minasatene' => 76, 'Balocci' => 143, 'Tondong Tallasa' => 111, 'Bungoro' => 90, 'Labakkang' => 98, "Ma'rang" => 75, 'Segeri' => 68, 'Mandalle' => 40, 'Liukang Tangaya' => 120, 'Liukang Kalmas' => 91, 'Liukang Tupabbiring' => 54, 'Liukang Tupabbiring Utara' => 85], 1, 0, 'hbar'],
        ['Jumlah Pulau Berpenghuni dan Tidak Berpenghuni', 'BAPPELITBANGDA', 'KWL', '', 'Pulau', ['Berpenghuni' => 0.58, 'Tidak Berpenghuni' => 0.42], 115, 0, 'donut'],
        ['Jumlah Desa dan Kelurahan Menurut Kecamatan', 'SETDA', 'KWL', 'P', 'Desa/Kel', ['Pangkajene' => 9, 'Minasatene' => 8, 'Balocci' => 5, 'Tondong Tallasa' => 6, 'Bungoro' => 8, 'Labakkang' => 13, "Ma'rang" => 10, 'Segeri' => 6, 'Mandalle' => 6, 'Liukang Tangaya' => 9, 'Liukang Kalmas' => 7, 'Liukang Tupabbiring' => 9, 'Liukang Tupabbiring Utara' => 7], 1, 0, 'hbar'],
        ['Jumlah Kendaraan Bermotor Terdaftar', 'DISHUB', 'KWL', '', 'Unit', ['Sepeda Motor' => 0.86, 'Mobil Penumpang' => 0.08, 'Mobil Barang' => 0.05, 'Bus' => 0.01], 168000, 0.05, 'bar'],
        ['Jumlah Penumpang Kapal Penyeberangan Antar Pulau', 'DISHUB', 'KWL', 'P', 'Orang', ['Pelabuhan Maccini Baji' => 0.46, 'Pelabuhan Biringkassi' => 0.21, 'Dermaga Pulau' => 0.33], 96000, 0.07, 'line'],
        ['Jumlah Kecelakaan Lalu Lintas', 'DISHUB', 'TRB', 'S', 'Kejadian', 'total', 132, -0.04, 'line'],
    ];

    /** Dataset tambahan berbasis pola, agar setiap OPD/kecamatan punya katalog yang wajar. */
    public const TEMPLATES = [
        ['Rekapitulasi Pegawai %s Menurut Pendidikan', 'HOME', '', 'Orang', ['SD/SMP' => 0.04, 'SMA' => 0.21, 'D3' => 0.12, 'S1/D4' => 0.52, 'S2/S3' => 0.11], 120],
        ['Realisasi Anggaran %s', 'HOME', '', 'Rupiah', ['Pagu' => 0.53, 'Realisasi' => 0.47], 28000000000],
        ['Capaian Kinerja Program %s', 'HOME', 'P', '%', 'totalp', 88],
        ['Jumlah Layanan Publik yang Diberikan %s', 'HOME', '', 'Layanan', 'total', 4200],
    ];

    /** Sektor utama tiap OPD untuk dataset berbasis pola. */
    public const HOME = [
        'SETDA' => 'PEM', 'SETWAN' => 'PEM', 'INSPEKTORAT' => 'PEM', 'BAPPELITBANGDA' => 'PEM', 'BKAD' => 'PEM', 'BAPENDA' => 'PEM',
        'BKPSDM' => 'PEM', 'BPBD' => 'TRB', 'KESBANGPOL' => 'TRB', 'DISDIKBUD' => 'PDK', 'DINKES' => 'KES', 'RSUD' => 'KES',
        'DINSOS' => 'SOS', 'DPUTR' => 'INF', 'PERKIMTAN' => 'INF', 'SATPOLPP' => 'TRB', 'DLH' => 'INF', 'DISDUKCAPIL' => 'KPD',
        'DPMD' => 'SOS', 'DPPKBP3A' => 'SOS', 'DISHUB' => 'KWL', 'DISKOMINFO' => 'PEM', 'DISKOPUMDAG' => 'EKO', 'DPMPTSP' => 'EKO',
        'DISPORAPAR' => 'EKO', 'DISPUSIP' => 'PDK', 'DISNAKER' => 'KPD', 'DISPERTAN' => 'PTN', 'DKP' => 'PTN', 'DISKAN' => 'PTN',
    ];

    public const KEC_TEMPLATES = [
        ['Jumlah Rukun Tetangga dan Rukun Warga di %s', 'KWL', '', 'Unit', ['RT' => 0.78, 'RW/Dusun' => 0.22], 260],
        ['Jumlah Sarana Ibadah di %s', 'SOS', '', 'Unit', ['Masjid' => 0.78, 'Musala' => 0.2, 'Gereja' => 0.02], 70],
        ['Jumlah Penerbitan Surat Keterangan di %s', 'PEM', '', 'Dokumen', 'total', 2100],
    ];

    public function run(): void
    {
        $this->orgs = Organization::pluck('id', 'short')->all();
        $this->sectors = Sector::pluck('id', 'code')->all();
        mt_srand(20261220);

        foreach (self::SPECS as $i => [$title, $org, $sector, $flags, $unit, $dim, $base, $growth, $chart]) {
            $this->make($title, $org, $sector, $flags, $unit, $dim, $base, $growth, $chart, $i);
        }

        $n = count(self::SPECS);
        foreach (MasterSeeder::ORGS as [$short, $name]) {
            foreach (self::TEMPLATES as $t => [$title, $sector, $flags, $unit, $dim, $base]) {
                if (($t + strlen($short)) % 3 === 0 && $t !== 2) {
                    continue; // tidak semua OPD punya semua pola
                }
                $sector = $sector === 'HOME' ? self::HOME[$short] : $sector;
                $this->make(sprintf($title, $name), $short, $sector, $flags, $unit, $dim, $base * (0.4 + mt_rand(0, 160) / 100), 0.03, $dim === 'totalp' || $dim === 'total' ? 'line' : 'bar', $n++);
            }
        }
        foreach (array_keys(MasterSeeder::KECAMATAN) as $kec) {
            $short = Organization::where('name', 'Kecamatan '.$kec)->value('short');
            foreach (self::KEC_TEMPLATES as [$title, $sector, $flags, $unit, $dim, $base]) {
                $this->make(sprintf($title, 'Kecamatan '.$kec), $short, $sector, $flags, $unit, $dim, $base * MasterSeeder::KECAMATAN[$kec] / 26, 0.02, $dim === 'total' ? 'line' : 'bar', $n++);
            }
        }

        // Beberapa data prioritas belum tersedia (sedang dihimpun produsen)
        foreach ([
            ['Indeks Ketahanan Pangan Kecamatan', 'DKP', 'PTN', 'PS'],
            ['Persentase Balita Gizi Buruk Mendapat Perawatan', 'DINKES', 'KES', 'PSM'],
            ['Jumlah Rumah Tangga Pengguna Energi Surya', 'DLH', 'INF', 'PS'],
            ['Jumlah Lahan Sawah Dilindungi', 'DISPERTAN', 'PTN', 'P'],
            ['Persentase Desa dengan Jaringan 4G', 'DISKOMINFO', 'KWL', 'P'],
            ['Jumlah Anak Tidak Sekolah', 'DISDIKBUD', 'PDK', 'PSM'],
            ['Jumlah Lansia Terlantar Mendapat Layanan', 'DINSOS', 'SOS', 'PM'],
            ['Jumlah Rumah Tangga Terdampak Abrasi', 'BPBD', 'TRB', 'P'],
        ] as [$title, $org, $sector, $flags]) {
            $d = $this->make($title, $org, $sector, $flags, null, 'none', 0, 0, 'bar', $n++);
            $d->update(['is_available' => false]);
        }

        // Contoh alur verifikasi: diajukan produsen (menunggu walidata) & dikembalikan untuk perbaikan
        foreach ([
            ['Jumlah Posyandu Aktif Menurut Kecamatan', 'DINKES', 'KES', 'PM', 'Unit', 'kec', 360, 0.02, 'bar', 'review', null],
            ['Jumlah Ibu Hamil Mendapat Tablet Tambah Darah', 'DINKES', 'KES', 'PSM', 'Orang', 'kec', 6900, 0.01, 'bar', 'review', null],
            ['Jumlah Satuan Pendidikan Terakreditasi', 'DISDIKBUD', 'PDK', 'P', 'Unit', ['A' => 0.28, 'B' => 0.51, 'C' => 0.14, 'Belum' => 0.07], 760, 0.01, 'donut', 'review', null],
            ['Jumlah Pindah Datang Penduduk', 'DISDUKCAPIL', 'KPD', '', 'Jiwa', ['Pindah' => 0.48, 'Datang' => 0.52], 5200, 0.03, 'bar', 'rejected', 'Mohon lengkapi data tahun 2025 dan sebutkan sumber (SIAK) pada metodologi.'],
            ['Jumlah Guru Bersertifikat Pendidik', 'DISDIKBUD', 'PDK', '', 'Orang', 'jk', 2900, 0.04, 'bar', 'draft', null],
        ] as [$title, $org, $sector, $flags, $unit, $dim, $base, $growth, $chart, $status, $note]) {
            $d = $this->make($title, $org, $sector, $flags, $unit, $dim, $base, $growth, $chart, $n++);
            $d->timestamps = false;
            $d->update(['status' => $status, 'review_note' => $note, 'views' => 0, 'downloads' => 0]);
        }
    }

    protected function make(string $title, string $org, string $sector, string $flags, ?string $unit, $dim, float $base, float $growth, string $chart, int $i): Dataset
    {
        $orgId = $this->orgs[$org];
        $this->codes[$org] = ($this->codes[$org] ?? 0) + 1;
        $freq = in_array($unit, ['Kunjungan', 'Kasus', 'Kejadian'], true) && $i % 4 === 0 ? 'bulanan' : ($i % 11 === 0 ? 'semesteran' : 'tahunan');
        $firstYear = 2020 + ($i % 3 === 0 ? 1 : 0);
        $lastYear = $i % 5 === 0 ? 2024 : 2025;

        // Tanggal input menyebar 2016–2026 (lebih banyak di tahun-tahun terakhir)
        $inputYear = min(2026, 2016 + (int) floor(pow(mt_rand(0, 1000) / 1000, 0.45) * 11));
        $input = Carbon::create($inputYear, mt_rand(1, 12), mt_rand(1, 28), mt_rand(8, 16), mt_rand(0, 59));
        if ($input->isFuture()) {
            $input = now()->subDays(mt_rand(5, 300));
        }
        $updated = Carbon::create(2026, 1, 1)->addDays(mt_rand(0, 345))->setTime(mt_rand(8, 16), mt_rand(0, 59));

        $orgName = Organization::find($orgId)->name;
        $dimLabel = match (true) {
            $dim === 'kec' || $dim === 'kecp' => 'Kecamatan',
            $dim === 'jk' => 'Jenis Kelamin',
            $dim === 'total' || $dim === 'totalp' || $dim === 'none' => 'Wilayah',
            is_array($dim) && isset($dim['Pangkajene']) => 'Kecamatan',
            default => 'Kategori',
        };

        $dataset = Dataset::create([
            'title' => $title,
            'code' => $org.'/'.str_pad((string) $this->codes[$org], 3, '0', STR_PAD_LEFT),
            'organization_id' => $orgId,
            'sector_id' => $this->sectors[$sector],
            'nature' => str_contains($flags, 'P') ? 'prioritas' : 'non_prioritas',
            'is_sdgs' => str_contains($flags, 'S'),
            'is_spm' => str_contains($flags, 'M'),
            'frequency' => $freq,
            'unit' => $unit,
            'dimension' => $dimLabel,
            'chart' => $chart,
            'description' => "Data {$title} di Kabupaten Pangkajene dan Kepulauan yang dihimpun oleh {$orgName}. "
                .'Data disajikan '.($dimLabel === 'Wilayah' ? 'untuk tingkat kabupaten' : "menurut {$dimLabel}")
                .' dan dimutakhirkan secara '.mb_strtolower(Dataset::FREQUENCIES[$freq]).' sesuai prinsip Satu Data Indonesia.',
            'methodology' => str_contains($flags, 'P')
                ? 'Kompilasi produk administrasi dari laporan rutin unit kerja, diverifikasi walidata sebelum diterbitkan.'
                : 'Rekapitulasi data administrasi internal perangkat daerah.',
            'source' => $orgName,
            'tags' => implode(', ', array_filter([$unit === '%' ? 'persentase' : null, str_contains($flags, 'S') ? 'sdgs' : null, str_contains($flags, 'M') ? 'spm' : null, mb_strtolower(explode(' ', $title)[0])])),
            'status' => 'published',
            'views' => (int) (mt_rand(40, 2600) * (str_contains($flags, 'P') ? 2.2 : 1)),
            'downloads' => 0,
            'input_at' => $input,
        ]);
        $dataset->downloads = (int) ($dataset->views * mt_rand(18, 55) / 100);
        $dataset->timestamps = false;
        $dataset->created_at = $input;
        $dataset->updated_at = $updated->max($input);
        $dataset->save();

        if ($dim !== 'none') {
            $this->values($dataset, $dim, $base, $growth, $firstYear, $lastYear, $unit);
        }

        return $dataset;
    }

    protected function values(Dataset $d, $dim, float $base, float $growth, int $y0, int $y1, ?string $unit): void
    {
        $labels = match (true) {
            $dim === 'kec' => array_map(fn ($w) => $w / array_sum(MasterSeeder::KECAMATAN), MasterSeeder::KECAMATAN),
            $dim === 'kecp' => array_map(fn () => 1, MasterSeeder::KECAMATAN),
            $dim === 'jk' => ['Laki-laki' => 0.494, 'Perempuan' => 0.506],
            $dim === 'total' || $dim === 'totalp' => ['Kabupaten Pangkajene dan Kepulauan' => 1],
            default => $dim,
        };
        $pct = in_array($dim, ['kecp', 'totalp'], true) || in_array($unit, ['%', 'Indeks', 'Rasio', 'Skor', 'Menit'], true);
        $round = $pct || in_array($unit, ['Km', 'Ha', 'Ton/hari', 'Km²'], true) ? 2 : 0;
        $rows = [];
        foreach (range($y0, $y1) as $y) {
            $sort = 0;
            foreach ($labels as $label => $w) {
                $noise = 1 + (mt_rand(-50, 50) / 1000);
                if ($dim === 'kecp') {
                    $islandPenalty = str_starts_with($label, 'Liukang') ? 0.9 : 1.02;
                    $v = min(100, $base * $islandPenalty * pow(1 + $growth, $y - 2020) * (1 + mt_rand(-60, 60) / 1000));
                } elseif ($growth == 0.0 && is_array($dim) && $base == 1) {
                    $v = $w; // nilai tetap (luas wilayah, jumlah desa, dsb.)
                } else {
                    $v = $base * $w * pow(1 + $growth, $y - 2020) * $noise;
                }
                $rows[] = ['dataset_id' => $d->id, 'year' => $y, 'label' => $label, 'value' => round($v, $round), 'sort' => $sort++];
            }
        }
        foreach (array_chunk($rows, 300) as $chunk) {
            DB::table('dataset_values')->insert($chunk);
        }
    }
}
