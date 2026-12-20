# Satu Data Pangkep

**Portal Satu Data Kabupaten Pangkajene dan Kepulauan** (satudata.pangkepkab.go.id), dikelola Diskominfo SP selaku walidata,
bersama BPS sebagai pembina data dan seluruh perangkat daerah sebagai produsen data (Perpres 39/2019).

TALL stack: Tailwind CSS 4, Alpine.js, Laravel 13, Livewire 4, panel admin Filament 5. Grafik dibuat sendiri dengan SVG (tanpa
pustaka grafik), jadi ringan dan tanpa CDN.

Tampilan sengaja berbeda dari portal utama, SITANPAN, dan Info Pangan: navigasi atas dengan menu tarik-turun + laci menu di
ponsel, hero kobalt gelap bergradasi, palet kabut terang + kobalt + koral dengan aksen warna per sektor, font Bricolage Grotesque + Instrument Sans + JetBrains Mono, motif kisi titik.

## Kebutuhan
- PHP 8.3+ (ekstensi: sqlite/mysql, intl, mbstring, fileinfo, zip)
- Composer 2, Node.js 20+

## Instalasi cepat (SQLite)
```bash
composer run setup      # install, .env, migrasi + data contoh, build aset
php artisan serve       # buka http://localhost:8000
```
Untuk MySQL/MariaDB: ubah `DB_CONNECTION=mysql`, `DB_DATABASE=satudata`, dst. di `.env`, lalu `php artisan migrate:fresh --seed`.

Jadwal sinkron integrasi (opsional): tambahkan cron `* * * * * php artisan schedule:run` agar `satudata:sync` berjalan tiap jam.

## Akun contoh (password semua: `password`)
| Email | Peran | Hak akses |
|---|---|---|
| superadmin@satudata.pangkepkab.go.id | Super Admin | Semua, termasuk pengguna & pengaturan situs |
| walidata@satudata.pangkepkab.go.id | Walidata (Diskominfo) | Semua data, verifikasi, master, konten, permintaan data |
| pembina@satudata.pangkepkab.go.id | Pembina Data (BPS) | Baca semua data + menerbitkan / mengembalikan data yang diajukan |
| dinkes@ · disdikbud@ · disdukcapil@satudata.pangkepkab.go.id | Produsen Data (OPD) | Dataset & metadata milik OPD-nya saja, lalu ajukan verifikasi |
| pimpinan@satudata.pangkepkab.go.id | Pimpinan | Dasbor & semua data (baca saja) |

Panel admin: `/admin` (`/login` diarahkan otomatis). **Ganti semua password sebelum produksi** dan aktifkan 2FA (menu profil).

## Fitur situs publik
- **Beranda**: pencarian besar, kartu sorotan data, ringkasan (total, tersedia/belum, prioritas, non prioritas, SDGs, SPM, metadata,
  produsen, unduhan), grafik persentase data per kategori sektoral (klik batang → infografik sektor), pertumbuhan katalog per tahun,
  dataset populer, **Daftar Data Prioritas** (cari + filter tersedia/belum), dataset terbaru, integrasi data, publikasi, rencana aksi.
- **Dataset**: filter produsen data (dengan jumlah), kategori sektoral, sifat (prioritas/non), SDGs, SPM, frekuensi, urutan.
  Detail: grafik per rincian & tren tahunan (pilih tahun), tabel lengkap, unduh **CSV/JSON**, tautan API, kutipan sitasi,
  metadata terkait, dataset terkait, penghitung dilihat/diunduh.
- **Metadata**: tab Kegiatan, Variabel, Indikator (format INDAH/SIRUSA BPS), filter tahun & pencarian, halaman detail kegiatan.
- **Infografik**: karusel kategori sektoral, grafik prioritas vs non prioritas, donat komposisi, kelengkapan data per sektor,
  SDGs per sektor; halaman per sektor dengan statistik, produsen, sorotan tren, dan daftar data.
- **Diseminasi**: dokumen, infografis, video (YouTube). Sampul otomatis berwarna sektor bila tidak mengunggah gambar.
- **Integrasi data**: data dari aplikasi lain (SIAK, SIMPUS, SIMUDA, Info Pangan, SIRANAP, LAPOR!) dengan statistik, grafik, tabel.
  Isi `api_url` di admin agar ditarik otomatis (`php artisan satudata:sync`).
- **Tata kelola**: data prioritas, produsen data (per OPD & kecamatan), rencana aksi Satu Data dengan progres.
- **Layanan**: permintaan data bertiket + lacak status, dokumentasi **API terbuka** (`/api/v1/datasets`, `/api/v1/datasets/{slug}`,
  `/api/v1/sektor`, `/api/v1/produsen`, `/api/v1/statistik`), halaman tentang, dasar hukum, forum satu data, kebijakan data, FAQ.
- Pencarian global (Ctrl/⌘ K), jam WITA, laci menu di ponsel, animasi muncul halus (menghormati *reduce motion*).

## Panel admin
- **Dataset**: isi identitas & klasifikasi, nilai data dalam tabel (tahun × rincian), **Impor CSV** (tempel dari Excel/Sheets,
  mendukung format angka 1.234,5), tab Menunggu verifikasi / Draf / Prioritas / Belum tersedia.
- **Alur verifikasi**: produsen menyimpan sebagai draf → *Ajukan verifikasi* → walidata/pembina *Setujui & terbitkan* atau
  *Kembalikan* dengan catatan. Perubahan produsen pada data yang sudah terbit otomatis masuk antrean verifikasi lagi.
- **Metadata statistik** (kegiatan + variabel + indikator), produsen data, kategori sektoral, diseminasi, integrasi (JSON),
  rencana aksi, permintaan data (tanggapi + lampiran), halaman, FAQ, pengguna & peran, pengaturan situs.
- Dasbor: ringkasan, grafik per sektor, antrean verifikasi (atau "perlu tindakan" untuk produsen). Log aktivitas tersimpan.

## Catatan data
Semua angka dataset, metadata, integrasi, dan publikasi adalah **data contoh** untuk demo, bukan angka resmi.
Nama OPD mengikuti nomenklatur umum; sesuaikan dengan SOTK Pemkab Pangkep terbaru di menu Master → Produsen data.

## Tes
```bash
php artisan test
```
