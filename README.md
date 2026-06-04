<h1 align="center">SIPENA</h1>
<p align="center"><strong>Sistem Pengolahan Nilai Siswa</strong></p>

<p align="center">
<img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
<img src="https://img.shields.io/badge/Filament-3.3-FDAE4B?logo=laravel&logoColor=white" alt="Filament 3.3">
<img src="https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
<img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white" alt="MySQL/MariaDB">
<img src="https://img.shields.io/badge/License-MIT-green" alt="License MIT">
</p>

---

## Tentang SIPENA

**SIPENA** adalah aplikasi pengolahan nilai siswa berbasis web untuk institusi pendidikan. Aplikasi ini membantu mengelola data siswa, data guru, dan nilai secara cepat, rapi, dan terstruktur — mulai dari input nilai, perhitungan nilai akhir otomatis, penentuan status kelulusan, hingga penyajian rapor yang dapat diunduh.

Aplikasi dibangun dengan menerapkan dua pendekatan pemrograman secara terpadu:

- **Pemrograman Terstruktur** — logika program (validasi, perhitungan nilai akhir, penentuan kelulusan, pengolahan laporan) ditangani oleh fungsi/prosedur pada kelas utilitas `NilaiHelper`.
- **Pemrograman Berorientasi Objek (OOP)** — entitas sistem (Siswa, Guru, Nilai) dimodelkan sebagai class dengan atribut, method, dan relasi.

## Fitur Utama

- Autentikasi dan hak akses berdasarkan role (Admin, Guru, Siswa).
- Manajemen data siswa dan guru (CRUD) oleh admin.
- Input dan pengelolaan nilai (Tugas, UTS, UAS).
- Validasi nilai pada rentang 0–100.
- Perhitungan nilai akhir otomatis: **(30% × Tugas) + (30% × UTS) + (40% × UAS)**.
- Penentuan status kelulusan otomatis (Lulus bila nilai akhir ≥ 70).
- Pembatasan akses: guru hanya mengelola nilai mata pelajarannya, siswa hanya melihat datanya sendiri.
- Rapor siswa yang dapat diunduh dalam format PDF.
- Manajemen profil (nama, email, password, foto).
- Pembangkitan NIS dan kode guru otomatis.

## Hak Akses Pengguna

| Role | Hak Akses |
|------|-----------|
| **Admin** | CRUD penuh data siswa, guru, dan nilai; mengelola laporan. |
| **Guru** | Input dan ubah nilai pada mata pelajaran yang diampu; melihat rekap nilai. |
| **Siswa** | Melihat nilai pribadi dan status kelulusan; mengunduh rapor. |

## Teknologi

- **Laravel 12** — framework aplikasi.
- **Filament 3.3** — panel administrasi (antarmuka).
- **Eloquent ORM** — pemodelan dan relasi data.
- **MySQL / MariaDB** — basis data.
- **barryvdh/laravel-dompdf** — pembuatan rapor PDF.

## Persyaratan Sistem

- PHP 8.2 atau lebih baru
- Composer
- MySQL / MariaDB
- Node.js & NPM (opsional, untuk membangun aset)

## Instalasi

1. Clone repository

   ```bash
   git clone <url-repository> sipena
   cd sipena
   ```

2. Install dependency

   ```bash
   composer install
   ```

3. Salin file environment dan buat application key

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Konfigurasi koneksi database di file `.env`

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sipena
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migrasi beserta data awal

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Buat symbolic link storage (untuk foto profil)

   ```bash
   php artisan storage:link
   ```

7. Jalankan aplikasi

   ```bash
   php artisan serve
   ```

   Akses aplikasi di `http://127.0.0.1:8000/app`.

## Akun Demo

Setelah menjalankan seeder, tersedia akun berikut (password: `password`):

| Role | Email |
|------|-------|
| Admin | admin@sekolah.test |
| Guru | budi@sekolah.test |
| Siswa | ahmad@sekolah.test |

## Struktur Penting

| Berkas | Keterangan |
|--------|------------|
| `app/Support/NilaiHelper.php` | Fungsi terstruktur: validasi, perhitungan, kelulusan, laporan. |
| `app/Support/RaporService.php` | Penyusunan dan unduh rapor PDF. |
| `app/Models/Nilai.php` | Model dengan event `saving` yang memanggil NilaiHelper (titik integrasi OOP & terstruktur). |
| `app/Models/{Siswa,Guru,User}.php` | Model entitas beserta relasi. |
| `app/Filament/Resources/` | Resource Siswa, Guru, dan Nilai. |
| `app/Policies/` | Pengaturan hak akses per role. |

## Rumus dan Ketentuan

- **Nilai Akhir** = (30% × Tugas) + (30% × UTS) + (40% × UAS)
- **Rentang nilai valid**: 0–100
- **Kelulusan**: nilai akhir ≥ 70 dinyatakan **Lulus**, selain itu **Tidak Lulus**

## Lisensi

Proyek ini menggunakan kerangka kerja Laravel yang berlisensi [MIT](https://opensource.org/licenses/MIT).
