# EduMeet — Panduan Pemasangan (Laragon, Windows)

Paket ini berisi **file aplikasi** (app, routes, views, migration, seeder, CSS/JS) yang ditimpa ke atas
project Laravel baru, ditambah file SQL database `edumeet_db.sql`.

Syarat: Laragon (Full) dengan PHP 8.2+, MySQL, dan Composer. Laravel yang dipakai: **11 atau 12**.

---
## A. Cara Cepat (otomatis)

1. **Start All** di Laragon (Apache/Nginx + MySQL harus hijau).
2. Buka **Terminal Laragon** (klik kanan tray Laragon → Terminal), lalu:
   ```
   cd C:\laragon\www
   composer create-project laravel/laravel edumeet
   ```
3. **Ekstrak ZIP ini ke dalam `C:\laragon\www\edumeet`** (gabungkan folder, pilih *Replace/Timpa* jika ditanya).
   Hasilnya harus seperti ini — `PANDUAN.md`, `pasang.bat`, `setup-env.ps1` sejajar dengan file `artisan`:
   ```
   edumeet\
   ├─ app\ ... database\ ... public\ ... resources\ ... routes\
   ├─ artisan
   ├─ pasang.bat
   └─ setup-env.ps1
   ```
4. Di Terminal Laragon:
   ```
   cd C:\laragon\www\edumeet
   pasang.bat
   ```
   Skrip akan: hapus migration bawaan Laravel, atur `.env`, atur zona waktu WIB, buat database
   `edumeet_db`, menjalankan `migrate:fresh --seed`, dan `storage:link`.
5. Buka **http://edumeet.test** (Laragon auto-virtual-host; perlu *Menu → Apache → Reload*) atau jalankan
   `php artisan serve` lalu buka http://127.0.0.1:8000.

### Akun demo
| Role    | Email                  | Password            |
|---------|------------------------|---------------------|
| Admin   | admin@edumeet.test     | Admin@EduMeet2026   |
| Peserta | peserta@edumeet.test   | Peserta@2026        |

(peserta2 … peserta5 @edumeet.test memakai password yang sama dengan peserta.)

---
## B. Cara Manual (langkah demi langkah)

1. **Buat project**: `cd C:\laragon\www` → `composer create-project laravel/laravel edumeet`
2. **Salin file**: ekstrak ZIP ke folder `edumeet` (menimpa `routes\web.php`, dll).
3. **Hapus migration bawaan** (bentrok dengan tabel `users` milik EduMeet):
   hapus 3 file `database\migrations\0001_01_01_*.php`. (Opsional: hapus `resources\views\welcome.blade.php`.)
4. **Buat database `edumeet_db`**
   - phpMyAdmin (Laragon → Menu → MySQL → phpMyAdmin, user `root`, password kosong) → *New* →
     nama `edumeet_db`, collation `utf8mb4_unicode_ci` → Create. **atau**
   - HeidiSQL (Laragon → Database) → klik kanan sesi → *Create new → Database*.
5. **Edit `.env`** (ganti/aktifkan baris berikut — hapus tanda `#` di depan DB_HOST dst.):
   ```
   APP_NAME=EduMeet
   APP_URL=http://edumeet.test
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=edumeet_db
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```
6. **Zona waktu**: di `config\app.php` ubah `'timezone' => 'UTC'` menjadi `'timezone' => 'Asia/Jakarta'`.
7. **Isi database — pilih SATU:**
   - **Opsi 1 (migration + seeder):**
     ```
     php artisan migrate:fresh --seed
     ```
   - **Opsi 2 (impor SQL):** phpMyAdmin → pilih `edumeet_db` → tab *Import* → pilih `edumeet_db.sql` → Go.
     (Jangan jalankan opsi 1 sesudahnya kecuali dengan `migrate:fresh`.)
8. **Link storage** (agar poster & foto profil tampil): `php artisan storage:link`
   (jika gagal di Windows, jalankan Terminal Laragon sebagai *Administrator*).
9. **Jalankan**: buka http://edumeet.test atau `php artisan serve`.

---
## C. Struktur File yang Ditambahkan

```
app/Http/Controllers/
  PublicController.php  ProfileController.php
  Auth/AuthController.php
  Admin/{Dashboard,Seminar,Registration,Certificate,Report}Controller.php
  User/{Dashboard,Registration,Certificate}Controller.php
app/Http/Middleware/RoleMiddleware.php
app/Http/Requests/{Register,Seminar,Profile}Request.php
app/Models/{User,Category,Seminar,Registration,Certificate}.php
app/Policies/{Registration,Certificate}Policy.php     (auto-discovery Laravel)
database/migrations/2026_01_01_00000{1..5}_*.php
database/seeders/DatabaseSeeder.php
routes/web.php
resources/views/ (layouts, partials, auth, admin, user, profile, seminars, errors)
public/css/edumeet.css  public/js/edumeet.js
edumeet_db.sql                                        (dump database + data demo)
```

## D. Fitur → Lokasi

| Fitur | Cara mengakses |
|---|---|
| Landing, daftar & detail seminar, tentang | `/`, `/seminar`, `/seminar/{slug}`, `/tentang-kami` |
| Cari judul & filter kategori | `/seminar?q=laravel&category=1` |
| Register / Login / Logout | `/register`, `/login` |
| Dashboard admin | `/admin/dashboard` |
| CRUD seminar + kuota + poster | `/admin/seminars` |
| Verifikasi pendaftaran (terima/tolak) | `/admin/pendaftaran` |
| Unggah / ganti / hapus sertifikat | `/admin/sertifikat` |
| Laporan + ekspor CSV + cetak | `/admin/laporan` |
| Dashboard peserta | `/peserta/dashboard` |
| Daftar seminar → status → riwayat → sertifikat | `/peserta/pendaftaran`, `/peserta/riwayat`, `/peserta/sertifikat` |
| Profil (nama, foto, sandi) | `/profil` |

## E. Keamanan yang Diterapkan
- Password di-hash (cast `hashed`); CSRF di semua form; throttle login 10x/menit.
- `RoleMiddleware`: admin ≠ peserta (403 jika salah role); registrasi publik selalu `role=user`.
- `RegistrationPolicy` & `CertificatePolicy`: peserta hanya bisa melihat/mengunduh miliknya sendiri.
- Satu peserta satu pendaftaran per seminar: dicek di aplikasi **dan** `UNIQUE(user_id, seminar_id)` di database.
- Kuota dicek dalam transaksi (`lockForUpdate`) sehingga tidak bisa terlampaui.
- Upload tervalidasi (poster/foto: jpg/png/webp ≤ 2 MB; sertifikat: pdf/jpg/png ≤ 5 MB).
  Sertifikat disimpan di disk **privat** dan hanya bisa diunduh lewat route yang diotorisasi.

## F. Alur Uji Cepat
1. Login **peserta** → *Daftar Seminar* → buka seminar → **Daftar Sekarang** → status *Menunggu*.
2. Coba daftar lagi ke seminar yang sama → ditolak (sudah terdaftar).
3. Login **admin** → *Data Peserta & Verifikasi* → **Terima**.
4. Admin → *Manajemen Sertifikat* → **Unggah** PDF untuk peserta tersebut.
5. Login peserta lagi → *Sertifikat Saya* → **Unduh**.
6. Peserta mencoba membuka `/admin/dashboard` → **403**.

## G. Troubleshooting
| Gejala | Penyebab & solusi |
|---|---|
| `SQLSTATE[HY000] [1049] Unknown database` | Database belum dibuat → langkah B.4 |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL Laragon belum *Start* |
| `Table 'users' already exists` | Migration bawaan belum dihapus (B.3) atau SQL & migrate dijalankan bersamaan → `php artisan migrate:fresh --seed` |
| `Table 'sessions' doesn't exist` | `.env` belum `SESSION_DRIVER=file` → ubah lalu `php artisan config:clear` |
| Poster / foto profil tidak tampil | `php artisan storage:link` belum dijalankan |
| Tanggal tampil bahasa Inggris | `APP_LOCALE=id` belum diset → `php artisan config:clear` |
| `Class "..." not found` / route tak dikenal | `composer dump-autoload` lalu `php artisan optimize:clear` |
| Halaman 404 di `edumeet.test` | Laragon → Menu → Apache → Reload, atau pakai `php artisan serve` |
| Tanggal seminar demo sudah lewat | Edit tanggal & batas pendaftaran lewat *Manajemen Seminar* |
