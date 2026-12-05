# Sistem Informasi Manajemen Praktik Mandiri Bidan (SIM-PMB) — Bidan Evi

### Penugasan Ujian Akhir Semester (UAS) — Semester 5

<p>
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white">
  <img alt="Tailwind" src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white">
  <img alt="Vite" src="https://img.shields.io/badge/Vite-8.x-646CFF?logo=vite&logoColor=white">
</p>

Aplikasi rekam medis dan rekapitulasi pelayanan kebidanan untuk **Praktik Mandiri Bidan (PMB) Evi Yuzana Ihsan, Amd.Keb** (SIPB: 441/06/D.15/SIPB/2018). Sistem ini menggantikan buku register fisik dengan pencatatan digital yang mendukung filter **Nama, Usia, dan Alamat**, navigasi **Bulan 1–12 untuk seluruh tahun**, serta pencatatan **HPHT/TP, HPL, keluhan, diagnosa, terapi, dan tanggal kunjungan ulang**.

---

## Identitas Penugasan

| Keterangan | Detail |
|---|---|
| **Nama Mahasiswa** | Muhamad Iqbal |
| **NPM** | 24430006 |
| **Kelas / Program Studi** | RPL 2 — Ilmu Komputer (Rekayasa Perangkat Lunak) |
| **Universitas** | Universitas Muhammadiyah Metro |
| **Mata Kuliah** | Basis Data Lanjut (Semester 5) |
| **Dosen Pengampu** | Dedi Irawan, S.Kom., M.T.I. |
| **Studi Kasus / Mitra Observasi** | Praktik Mandiri Bidan (PMB) Evi |
| **Live Demo (Hosting)** | <http://klinik-bidan.gt.tc> |

---

## Ringkasan Sistem

SIM-PMB Bidan Evi dibangun untuk mendigitalisasi pencatatan rekam medis pasien, pemeriksaan **ANC (Antenatal Care)**, persalinan, pelayanan **KB**, **imunisasi**, jadwal kunjungan ulang, serta laporan rekapitulasi data pasien. Tujuannya agar pelayanan klinik menjadi lebih rapi, cepat, dan akurat:

- Data pasien dan riwayat kunjungan tersimpan terpusat dan tidak mudah hilang.
- Pencarian pasien berdasarkan nama, usia, alamat, bulan, tahun, dan jenis layanan dilakukan secara real-time.
- Perhitungan **HPL/TP otomatis** menggunakan Rumus Naegele sehingga mengurangi kesalahan hitung manual.
- Rekap bulanan/tahunan dan ekspor Excel memudahkan pelaporan ke dinas kesehatan maupun arsip internal.

---

## Fitur Utama

### 1. Autentikasi & Otorisasi
- Login dengan email, kata sandi, dan pilihan peran (**Bidan** atau **Asisten**), dilengkapi opsi *remember me*.
- Seluruh halaman operasional dilindungi middleware `auth`.
- Peran **Bidan** dapat mengelola akun asisten; **Asisten** hanya dapat mengelola profilnya sendiri.
- Logout dengan invalidasi sesi dan regenerasi token CSRF.

### 2. Dashboard
- Kartu statistik: total pasien, kunjungan bulan ini, kunjungan hari ini, total ANC, dan total KB.
- Distribusi layanan (UMUM, ANC, KB, IMUNISASI).
- Tren kunjungan 12 bulan pada tahun berjalan.
- Ringkasan kunjungan ulang 7 hari ke depan dan kunjungan ulang hari ini.
- Daftar 8 kunjungan terbaru beserta data pasien.

### 3. Register & Filter Pasien
- Filter real-time (AJAX/partial reload) berdasarkan:
  - **Nama** pasien
  - **Usia**
  - **Alamat**
  - **Bulan** (1–12)
  - **Tahun** (2026–2050)
  - **Jenis layanan** (UMUM, ANC, KB, IMUNISASI)
- Chip layanan, tombol reset filter, dan tombol "Bulan ini".
- Pagination 20 data per halaman dengan query string yang dipertahankan.
- Navigasi cepat ke rekap tahunan dan ekspor Excel sesuai filter aktif.

### 4. Pencatatan Kunjungan
- Form modal untuk mencatat kunjungan pasien baru maupun pasien lama.
- Pencarian/pemilihan pasien lama agar **tidak membuat data ganda**; identitas pasien dapat diperbarui saat kunjungan baru dicatat.
- Field kunjungan: tanggal kunjungan, jenis layanan, keluhan, diagnosa, terapi/obat/KB, HPHT, HPL/TP, tanggal kunjungan ulang, dan catatan klinis.
- **HPL/TP dihitung otomatis** dari HPHT dengan Rumus Naegele (`+7 hari, −3 bulan, +1 tahun`).
- `bulan` dan `tahun` diturunkan otomatis dari `tgl_kunjungan`.
- Edit dan hapus data kunjungan.

### 5. Detail Pasien
- Profil pasien: nama, usia (tahun/bulan/hari), alamat, nama suami/orang tua, nomor HP, dan foto profil.
- Statistik: total kunjungan, kunjungan pertama, kunjungan terakhir, kontrol berikutnya, dan kontrol terakhir.
- Estimasi usia kehamilan (minggu) dari HPHT kunjungan ANC terakhir.
- Layanan dominan pasien.
- Riwayat kunjungan lengkap dengan pencarian teks (tanggal, layanan, keluhan, diagnosa, terapi, catatan).
- Penanda kontrol yang terlewat atau jatuh tempo hari ini.

### 6. Kunjungan Ulang
- Tab status: **Hari Ini**, **Minggu Ini**, **Bulan Ini**, dan **Terlewat**.
- Filter nama pasien dan pagination.
- Counters jumlah jadwal untuk setiap status.

### 7. Rekap Tahunan
- Tabel 12 bulan untuk tahun yang dipilih (2026–2050).
- Setiap bulan memuat total kunjungan serta rincian ANC, KB, dan UMUM.
- Berguna sebagai pengganti buku register tahunan.

### 8. Perbandingan Bulan
- Membandingkan data kunjungan dua periode (bulan/tahun A dan B) secara berdampingan.
- Menampilkan daftar kunjungan beserta data pasien untuk masing-masing periode.

### 9. Ekspor Excel (.xlsx)
- Ekspor rekap pasien sesuai filter aktif menggunakan **PhpSpreadsheet**.
- Format laporan profesional: banner judul, header berwarna, zebra striping, border, auto-size kolom, freeze pane, dan auto-filter.
- Kolom: No, Hari, Tgl Kunjungan, Nama Lengkap, Usia, Alamat, Layanan, Keluhan, Diagnosa, Terapi/Obat/KB, HPHT, HPL/TP, Tgl Kunjungan Ulang.

### 10. Profil & Manajemen Akun
- Ubah nama, email/Gmail, jabatan, dan foto profil (jpg/jpeg/png/webp, maks. 4 MB).
- Ganti kata sandi dengan verifikasi kata sandi saat ini.
- Bidan dapat memperbarui akun asisten (nama, email, dan kata sandi opsional).
- Foto profil disimpan pada disk `public` (`storage/app/public/profil-bidan`).

### 11. Antarmuka Responsif
- Layout sidebar + topbar yang responsif untuk laptop, tablet, dan ponsel.
- Gaya visual kustom (`public/css/sip-ui.css`) dipadukan dengan Tailwind CSS dan Alpine.js.
- Notifikasi sukses/gagal dan validasi form berbahasa Indonesia.

---

## Struktur Basis Data

### Tabel `users`
Menyimpan akun Bidan dan Asisten.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint unsigned, PK | Primary key |
| `name` | string | Nama lengkap pengguna |
| `email` | string, unique | Email login |
| `email_verified_at` | timestamp, nullable | Verifikasi email |
| `password` | string | Hash kata sandi |
| `role` | string(20), index | `bidan` atau `asisten` (default `bidan`) |
| `foto_profil` | string, nullable | Path foto profil |
| `jabatan` | string | Jabatan (default "Bidan Praktik Mandiri") |
| `remember_token` | string, nullable | Token remember me |
| `created_at`, `updated_at` | timestamp | Timestamp |

### Tabel `pasien`
Menyimpan identitas pasien.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint unsigned, PK | Primary key |
| `nama_lengkap` | string(150), index | Nama pasien |
| `usia` | integer, nullable, index | Angka usia |
| `satuan_usia` | string(15) | `tahun`, `bulan`, atau `hari` |
| `alamat` | text, nullable | Alamat pasien |
| `nama_suami_ortu` | string(150), nullable | Nama suami/orang tua |
| `no_hp` | string(25), nullable | Nomor HP |
| `foto_profil` | string, nullable | Path foto pasien |
| `created_at`, `updated_at` | timestamp | Timestamp |

### Tabel `kunjungan`
Menyimpan transaksi pelayanan dan data klinis.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint unsigned, PK | Primary key |
| `pasien_id` | FK → `pasien.id` | `cascadeOnDelete` |
| `tgl_kunjungan` | date | Tanggal pelayanan |
| `bulan` | tinyint unsigned, index | 1–12, diturunkan dari tanggal |
| `tahun` | smallint unsigned, index | Tahun, diturunkan dari tanggal |
| `jenis_layanan` | string(30), index | `UMUM`, `ANC`, `KB`, `IMUNISASI` |
| `keluhan` | text, nullable | Keluhan pasien |
| `diagnosa` | string(255), nullable | Diagnosa |
| `terapi` | text, nullable | Terapi/obat/KB |
| `hpht` | date, nullable | Hari pertama haid terakhir |
| `hpl_tp` | date, nullable | HPL/TP hasil Rumus Naegele |
| `tgl_kunjungan_ulang` | date, nullable, index | Jadwal kontrol |
| `catatan_klinis` | text, nullable | Catatan tambahan |
| `created_at`, `updated_at` | timestamp | Timestamp |

### Tabel Pendukung
- `password_reset_tokens` — reset kata sandi.
- `sessions` — sesi login (`SESSION_DRIVER=database`).
- `cache`, `cache_locks` — cache aplikasi.
- `jobs`, `job_batches`, `failed_jobs` — antrean dan job.

### Relasi Antar Entitas

```mermaid
erDiagram
    PASIEN ||--o{ KUNJUNGAN : "memiliki riwayat"
    USERS ||--o{ KUNJUNGAN : "mencatat (oleh petugas)"

    PASIEN {
        bigint id PK
        string nama_lengkap
        int usia
        string satuan_usia
        text alamat
        string nama_suami_ortu
        string no_hp
        string foto_profil
    }

    KUNJUNGAN {
        bigint id PK
        bigint pasien_id FK
        date tgl_kunjungan
        tinyint bulan
        smallint tahun
        string jenis_layanan
        text keluhan
        string diagnosa
        text terapi
        date hpht
        date hpl_tp
        date tgl_kunjungan_ulang
        text catatan_klinis
    }

    USERS {
        bigint id PK
        string name
        string email
        string password
        string role
        string foto_profil
        string jabatan
    }
```

> Relasi fisik di database: `kunjungan.pasien_id` → `pasien.id` (one-to-many, cascade delete). Relasi petugas pencatat bersifat logis melalui autentikasi.

---

## Arsitektur & Teknologi

| Lapisan | Teknologi |
|---|---|
| Framework | **Laravel 13.45** (PHP ^8.3) |
| Bahasa | PHP 8.3+ |
| Database | MySQL 8.x / MariaDB |
| Templating | Blade |
| Styling | Tailwind CSS 4.x + CSS kustom (`public/css/sip-ui.css`) |
| Interaksi UI | Alpine.js 3.x (via CDN) |
| Build Tool | Vite 8.x + `laravel-vite-plugin` |
| Spreadsheet | `phpoffice/phpspreadsheet` |
| Testing | PHPUnit 12.x |
| Timezone | `Asia/Jakarta` |
| Locale | `id` / `id_ID` |

### Struktur Direktori Penting

```text
sip-bidan-evi/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   └── PasienKunjunganController.php
│   ├── Models/
│   │   ├── Kunjungan.php
│   │   ├── Pasien.php
│   │   └── User.php
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── auth/
│   ├── kunjungan/
│   ├── layouts/
│   ├── pasien/
│   ├── profil/
│   └── rekap/
├── routes/web.php
├── public/
└── .env.example
```

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP **8.3+** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`
- Composer 2.x
- MySQL/MariaDB
- Node.js 20+ dan npm (opsional, untuk build aset)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/bhwgaming44-ui/Catatan-pasien-yang-rapi-pelayanan-yang-lebih-tenang.git
cd Catatan-pasien-yang-rapi-pelayanan-yang-lebih-tenang

# 2. Install dependency PHP
composer install

# 3. Salin konfigurasi environment
cp .env.example .env
# Windows PowerShell:
# Copy-Item .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Buat database MySQL, misalnya: sip_bidan_evi
#    lalu sesuaikan variabel berikut di file .env:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=sip_bidan_evi
#    DB_USERNAME=root
#    DB_PASSWORD=

# 6. Jalankan migrasi dan data contoh
php artisan migrate --seed

# 7. Buat symbolic link storage (foto profil)
php artisan storage:link

# 8. (Opsional) Build aset frontend
npm install
npm run build

# 9. Jalankan server lokal
php artisan serve
```

Aplikasi dapat diakses di <http://127.0.0.1:8000>.

### Akun Demo (dari Seeder)

| Peran | Email | Kata Sandi |
|---|---|---|
| Bidan | `bidan@evi.id` | `password123` |
| Asisten | `asisten@evi.id` | `password123` |

> **Penting:** segera ubah kata sandi akun demo setelah instalasi, terutama pada lingkungan produksi.

---

## Alur Penggunaan Singkat

1. Login sebagai Bidan atau Asisten.
2. Buka menu **Register & Filter Pasien** untuk mencari pasien atau menekan **Tambah Pasien / Catat Kunjungan**.
3. Isi identitas pasien (baru) atau pilih pasien lama, lalu lengkapi data klinis.
4. Untuk layanan ANC, isi **HPHT** — sistem menghitung **HPL/TP** secara otomatis.
5. Tentukan **tanggal kunjungan ulang** agar pasien masuk daftar kontrol.
6. Pantau jadwal pada menu **Kunjungan Ulang** dan statistik pada **Dashboard**.
7. Gunakan **Rekap Tahunan**, **Bandingkan Bulan**, dan **Ekspor Excel** untuk pelaporan.

---

## Keamanan & Privasi Data

- Data medis hanya dapat diakses setelah autentikasi.
- Kata sandi disimpan dalam bentuk hash (bcrypt).
- File `.env` **tidak** disertakan ke repository (tercantum di `.gitignore`).
- `.env.example` hanya berisi placeholder aman tanpa kredensial produksi.
- Disarankan mengaktifkan HTTPS dan mengganti seluruh kredensial default saat produksi.

---

## Catatan Deployment (InfinityFree)

InfinityFree hanya menyimpan file di dalam direktori `htdocs`. Agar Laravel tetap aman, struktur yang digunakan adalah:

```text
htdocs/
├── index.php          # front controller (diarahkan ke laravel_core)
├── .htaccess
├── build/, css/       # aset publik
└── laravel_core/      # app, bootstrap, config, database, resources,
                       # routes, storage, vendor, .env, artisan
    └── .htaccess      # Require all denied (melindungi .env & vendor)
```

`index.php` memuat `laravel_core/vendor/autoload.php` dan `laravel_core/bootstrap/app.php`. Folder `laravel_core` dilindungi `.htaccess` agar tidak dapat diakses langsung dari browser.

---

## Lisensi

Proyek ini dibuat untuk keperluan **Ujian Akhir Semester (UAS) Semester 5** Mata Kuliah Basis Data Lanjut, Program Studi Ilmu Komputer (RPL), Universitas Muhammadiyah Metro.

© 2026 Muhamad Iqbal — SIM-PMB Bidan Evi.
