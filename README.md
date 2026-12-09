# Kelola Seminar Online (EduMeet)

## 1. Deskripsi Project

EduMeet (Seminar Management System) merupakan aplikasi berbasis web yang dibuat untuk membantu penyelenggara mengelola seminar, mengatur kuota, memverifikasi pendaftaran peserta, serta menerbitkan e-sertifikat. Bagi peserta, aplikasi ini membantu mencari seminar, mendaftar, memantau status pendaftaran, dan mengunduh sertifikat.

Aplikasi dikembangkan menggunakan Laravel, MySQL, Blade, HTML, CSS, dan JavaScript. Struktur halaman disusun dengan elemen HTML semantik, formulir dibuat dengan label dan pesan validasi yang jelas, dan tata letak dibuat responsif agar nyaman dipakai di layar laptop maupun HP.



## 2. Teknologi yang Digunakan

- **Laravel 12 (PHP 8.3+):** pengolahan data, autentikasi, dan logika aplikasi.
- **MySQL:** penyimpanan data (database `edumeet_db`).
- **Blade:** template halaman.
- **HTML:** penyusunan struktur halaman.
- **CSS dan Bootstrap 5:** pengaturan tampilan dan tata letak responsif.
- **JavaScript:** interaksi pada halaman (menu sidebar di layar kecil, konfirmasi hapus, pratinjau gambar).
- **Laragon:** lingkungan pengembangan lokal.

## 3. Fitur Aplikasi

Beberapa fitur yang terdapat dalam aplikasi EduMeet:

- Landing page, katalog seminar, detail seminar, dan halaman tentang kami.
- Pencarian seminar berdasarkan judul dan filter berdasarkan kategori.
- Registrasi dan login dengan dua peran: admin dan peserta.
- Dashboard admin: statistik, CRUD seminar, pengelolaan kuota, dan poster.
- Verifikasi pendaftaran: terima atau tolak.
- Pengelolaan e-sertifikat: unggah, ganti, dan hapus.
- Laporan pendaftaran, ekspor CSV, dan cetak.
- Dashboard peserta: pendaftaran seminar, status pendaftaran, riwayat, dan unduh sertifikat.
- Pengaturan profil dan foto.

## 4. Yang Saya Bangun / Amati

Dalam project ini, saya memeriksa dan merapikan struktur halaman, formulir, dan tata letak responsif aplikasi EduMeet.

**A. Elemen HTML semantik**

| Elemen HTML | Lokasi File | Fungsi |
|---|---|---|
| `nav` | `layouts/app.blade.php`, `layouts/dashboard.blade.php` | Menyediakan navigasi utama dan menu dashboard. |
| `main` | `layouts/app.blade.php`, `layouts/dashboard.blade.php` | Menandai area konten utama. |
| `aside` | `layouts/dashboard.blade.php` | Menjadi area sidebar navigasi dashboard. |
| `header` | `layouts/dashboard.blade.php` | Menampilkan judul halaman dan identitas pengguna. |
| `footer` | `layouts/app.blade.php` | Menampilkan informasi bagian bawah halaman. |
| `section` | `home.blade.php`, `seminars/index.blade.php` | Mengelompokkan konten berdasarkan bagian atau topik. |
| `h1` | semua halaman | Judul utama halaman (satu per halaman). |
| `h2` | `home.blade.php`, halaman dashboard | Judul bagian di dalam halaman. |
| `h3` | `partials/seminar-card.blade.php` | Judul kartu seminar di bawah judul bagian. |
| `table`, `thead`, `tbody` | `admin/seminars/index.blade.php`, `admin/registrations/index.blade.php`, `admin/reports/index.blade.php` | Menampilkan data dalam baris dan kolom. |

**B. Elemen formulir**

| Elemen / atribut | Lokasi File | Fungsi |
|---|---|---|
| `form` + `@csrf` | `auth/register.blade.php`, `auth/login.blade.php` | Mengirim data ke server dengan perlindungan CSRF. |
| `label for` + `input id` | `auth/register.blade.php`, `auth/login.blade.php` | Menghubungkan label dengan kolom isian. |
| `type="email"`, `type="password"`, `type="tel"` | `auth/register.blade.php` | Menyesuaikan jenis input dengan isi data. |
| `autocomplete` | `auth/register.blade.php`, `auth/login.blade.php` | Membantu browser mengisi data otomatis. |
| `invalid-feedback` | `auth/register.blade.php`, `auth/login.blade.php` | Menampilkan pesan validasi di bawah field yang salah. |

**C. Aturan tata letak responsif**

| Aturan | Lokasi File | Fungsi |
|---|---|---|
| `<meta name="viewport">` | `layouts/app.blade.php`, `layouts/dashboard.blade.php` | Membuat halaman menyesuaikan lebar layar perangkat. |
| `col-md-6 col-lg-4` | `home.blade.php`, `seminars/index.blade.php` | Kartu seminar 3 kolom (laptop), 2 kolom (tablet), 1 kolom (HP). |
| `@media (max-width: 991.98px)` | `public/css/edumeet.css` | Mengubah sidebar menjadi menu geser di layar sempit. |

## 5. Bukti Implementasi

### A. Navigasi dan Kerangka Halaman Publik

File: `resources/views/layouts/app.blade.php`

Baris: 11–48 dan 50–76

Cuplikan kode:

```html
<nav class="navbar navbar-expand-lg navbar-edu" aria-label="Navigasi utama">
    <!-- Menu: Beranda, Seminar, Tentang Kami, Masuk / Dashboard -->
</nav>

<main>
    @yield('content')
</main>

<footer class="footer mt-5">
    <!-- Tentang, tautan jelajahi, kontak -->
    <div class="text-center small">&copy; {{ date('Y') }} EduMeet. Seminar Management System.</div>
</footer>
```

Elemen `nav` digunakan untuk menu utama (diberi `aria-label` agar jelas bagi pembaca layar), `main` untuk menandai konten utama yang diisi tiap halaman lewat `@yield('content')`, dan `footer` untuk informasi penutup.

### B. Kerangka Dashboard (Admin dan Peserta)

File: `resources/views/layouts/dashboard.blade.php`

Baris: 14–41 (aside dan nav), 44–59 (header), 60–63 (main)

Cuplikan kode:

```html
<aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ route('home') }}">...</a>
    <nav aria-label="Menu dashboard">
        <!-- Menu sesuai peran: admin atau peserta -->
    </nav>
</aside>

<div class="dash-main">
    <header class="topbar">
        <h1 class="h5 mb-0">@yield('heading', 'Dashboard')</h1>
        <!-- Nama pengguna dan foto profil -->
    </header>

    <main class="dash-content">
        @yield('content')
    </main>
</div>
```

Elemen `aside` dipakai untuk sidebar, di dalamnya `nav` untuk menu. `header` memuat judul halaman (`h1`), dan `main` menandai konten utama.

### C. Penggunaan Section dan Hierarki Heading

File: `resources/views/home.blade.php`

Baris: 52–66

Cuplikan kode:

```html
<section class="section">
    <div class="container">
        <h2 class="section-title mb-0">Seminar Terdekat</h2>
        <!-- Kartu seminar -->
        @include('partials.seminar-card', ['seminar' => $seminar])
    </div>
</section>
```

File: `resources/views/partials/seminar-card.blade.php` (baris 5)

```html
<h3 class="h5 mb-3"><a href="{{ route('seminars.show', $seminar) }}">{{ $seminar->title }}</a></h3>
```

Elemen `section` mengelompokkan satu topik (seminar terdekat). `h1` berada di judul hero (`home.blade.php` baris 13), `h2` untuk judul bagian, dan `h3` untuk judul tiap kartu, sehingga hierarkinya berurutan tanpa lompatan level. Pada halaman katalog (`seminars/index.blade.php` baris 27), `h2` tersembunyi secara visual (`visually-hidden`) memastikan kartu `h3` tetap berada di bawah `h2`.

### D. Penggunaan Tabel pada Data Seminar

File: `resources/views/admin/seminars/index.blade.php`

Baris: 15–42

Cuplikan kode:

```html
<table class="table table-edu">
    <thead>
        <tr><th>Seminar</th><th>Jadwal</th><th>Kuota</th><th>Status</th><th class="text-end">Aksi</th></tr>
    </thead>
    <tbody>
        <!-- Satu baris per seminar -->
    </tbody>
</table>
```

Elemen `table` dipakai karena data seminar memiliki hubungan antarbaris dan kolom. `thead`, `tbody`, `tr`, dan `th` membedakan judul kolom dan isi data.

### E. Formulir Registrasi dengan Label dan Pesan Validasi

File: `resources/views/auth/register.blade.php`

Baris: 15–18 (nama), 22–25 (email), 36–39 (kata sandi)

Cuplikan kode:

```html
<label for="email" class="form-label">Email</label>
<input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
       class="form-control @error('email') is-invalid @enderror" required>
@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
```

Label terhubung ke input lewat `for` dan `id`, jadi mengklik label memfokuskan kolom. `type="email"` sesuai isi data, dan pesan kesalahan muncul tepat di bawah field yang bermasalah.

### F. Aturan Validasi dan Pesan Berbahasa Indonesia

File: `app/Http/Requests/RegisterRequest.php`

Baris: 17–22

Cuplikan kode:

```php
return [
    'name' => ['required', 'string', 'max:100'],
    'email' => ['required', 'email', 'max:150', 'unique:users,email'],
    'phone' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
    'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
];
```

File: `lang/id/validation.php` (baris 7, 11, 31, 34, 38, 40)

```php
'required' => ':attribute wajib diisi.',
'unique' => ':attribute sudah digunakan.',
'confirmed' => 'Konfirmasi :attribute tidak cocok.',
'password' => [
    'letters' => ':attribute harus mengandung setidaknya satu huruf.',
    'numbers' => ':attribute harus mengandung setidaknya satu angka.',
],
```

Setiap aturan punya pesan berbahasa Indonesia yang menjelaskan apa yang harus diperbaiki.

### G. Tata Letak Responsif

File: `public/css/edumeet.css`

Baris: 149–157

Cuplikan kode:

```css
@media (max-width: 991.98px) {
  .sidebar { position: fixed; left: -290px; z-index: 1050; transition: left .3s ease; top: 0; }
  .sidebar.show { left: 0; }
  .sidebar-backdrop { position: fixed; inset: 0; background: rgba(11,30,74,.5); z-index: 1040; display: none; }
  .sidebar-backdrop.show { display: block; }
  .dash-content { padding: 1.1rem; }
}
```

Pada layar di bawah 992 px, sidebar disembunyikan di luar layar dan dibuka dengan tombol hamburger (`#sidebarToggle`, diatur di `public/js/edumeet.js`). Kartu seminar memakai grid Bootstrap `col-md-6 col-lg-4`.

## 6. Riwayat Proses Pengerjaan

Proses pengerjaan dilakukan melalui beberapa tahapan:

1. Menentukan kebutuhan aplikasi: dua peran (admin dan peserta), alur pendaftaran, verifikasi, dan sertifikat.
2. Membuat kerangka aplikasi dengan bantuan AI (migration, model, controller, view, dan CSS).
3. Memasang dan menjalankan aplikasi di Laragon, lalu mengatasi kendala: konflik versi PHP (XAMPP vs Laragon) dan poster seminar yang tidak tampil sampai `php artisan storage:link` dijalankan.
4. Menguji alur admin dan peserta: pendaftaran, verifikasi, unggah poster, dan sertifikat.
5. Memeriksa struktur halaman dan menemukan kekurangan: judul dashboard belum memakai `h1`, hierarki heading melompat, label form belum terhubung ke input, dan pesan validasi belum berbahasa Indonesia.
6. Memperbaiki kekurangan tersebut, lalu memverifikasi lewat DevTools dan percobaan input salah pada formulir.

## 7. Kontribusi Saya

<!-- Sesuaikan dengan yang benar-benar kamu kerjakan -->
Kontribusi saya dalam project ini meliputi:

- Menentukan kebutuhan dan alur aplikasi.
- Memasang, menjalankan, dan menguji aplikasi di Laragon.
- Mengatasi kendala konfigurasi (versi PHP, `storage:link`, dan pengaturan `.env`).
- Mengunggah poster seminar dan menguji alur admin serta peserta.
- Memeriksa struktur halaman, formulir, dan tampilan responsif memakai DevTools.
- Mengelola repositori Git dan menyusun dokumentasi.

## 8. Keputusan Teknis

**Struktur:** Saya memakai elemen semantik `nav`, `aside`, `header`, `main`, `section`, dan `footer` dibandingkan `div` untuk semuanya. Elemen `nav` dan `aside` memberi tahu browser dan pembaca layar bagian mana yang menu dan bagian mana yang konten, sehingga pengguna bisa melompat langsung ke konten utama. Satu `h1` per halaman dengan urutan `h2` lalu `h3` membuat struktur dokumen mudah diikuti. Cara memastikannya: panel *Elements* dan *Accessibility* di DevTools menampilkan landmark dan urutan heading.

**Formulir:** Saya memakai `type="email"` untuk kolom email karena sesuai isi data dan memunculkan keyboard yang tepat di HP, serta aturan `unique:users,email` agar dua akun tidak memakai email yang sama. Kata sandi diwajibkan minimal 8 karakter dengan huruf dan angka karena sandi pendek mudah ditebak. Cara memastikan pesan validasi bekerja: kirim form kosong, isi email tanpa `@`, isi email yang sudah terdaftar (`peserta@edumeet.test`), isi sandi `abc`, dan isi konfirmasi sandi yang berbeda. Setiap kasus menampilkan pesan Indonesia di bawah field terkait.

**Tata letak responsif:** Saya mengubah sidebar menjadi menu geser pada lebar di bawah 992 px. Sidebar selebar 270 px akan memakan hampir seluruh layar HP sehingga tabel dan form sulit dibaca. Cara memastikannya: di Chrome tekan `F12` lalu `Ctrl+Shift+M`, uji lebar 1366 px (sidebar tetap, kartu 3 kolom) dan 375 px (sidebar tersembunyi, kartu 1 kolom, tombol hamburger membuka menu), dan pastikan tidak ada scroll horizontal.

## 9. Penggunaan AI

Kerangka awal kode aplikasi ini **dibuat oleh AI (Claude, Anthropic)** berdasarkan spesifikasi project yang saya berikan, meliputi migration, model, controller, view, CSS, dan panduan instalasi. AI juga membantu mengaudit struktur halaman dan menyusun perbaikan (hierarki heading, label formulir, pesan validasi bahasa Indonesia) serta menyusun draf dokumentasi ini.

Saya memasang, menjalankan, dan menguji hasilnya, mengatasi kendala yang muncul, serta memeriksa bahwa penjelasan dalam dokumen ini sesuai dengan kode yang ada di project.

## 10. Bukti Visual Project

### A. Tampilan Aplikasi

<img width="1916" height="975" alt="image" src="https://github.com/user-attachments/assets/7500d060-9398-46bc-89a6-338c854f5806" />
*Gambar 1. Landing page dengan navigasi, hero, dan seminar terdekat.*


<img width="1917" height="970" alt="image" src="https://github.com/user-attachments/assets/01f07186-1b49-40e8-90af-724ae6a1d540" />
*Gambar 2. Katalog seminar dengan pencarian judul dan filter kategori.*


<img width="1917" height="971" alt="image" src="https://github.com/user-attachments/assets/777661f5-46d9-4943-9000-cceaaae78ef5" />
*Gambar 3. Dashboard admin dengan sidebar, header, dan statistik.*


<img width="1912" height="968" alt="image" src="https://github.com/user-attachments/assets/3d7c79cd-61d6-4563-aade-e54a22ceab43" />
*Gambar 4. Halaman verifikasi pendaftaran yang menyajikan data dalam tabel.*


<img width="1906" height="972" alt="image" src="https://github.com/user-attachments/assets/9d2b8236-fa04-4f19-98f4-12c00c761cd5" />
*Gambar 5. Halaman status pendaftaran milik peserta.*

### B. Bukti Struktur Halaman

<img width="1905" height="981" alt="image" src="https://github.com/user-attachments/assets/1b0c6c00-d26d-41ee-966c-f6d88e0deb77" />
<img width="1917" height="916" alt="image" src="https://github.com/user-attachments/assets/476d4fc6-fc6a-49d0-b6fb-f6eef3b5febf" />
<img width="1916" height="902" alt="image" src="https://github.com/user-attachments/assets/329fa8d0-6cf1-43c2-86c9-0d54de4f7f35" />
<img width="1915" height="237" alt="image" src="https://github.com/user-attachments/assets/f1d9bdf5-96a7-4a86-9a0d-b0fa6a439c9a" />

*Gambar 6. Panel Elements memperlihatkan elemen nav, main, dan footer.*



<img width="1917" height="972" alt="image" src="https://github.com/user-attachments/assets/c91cba91-be73-4dbc-9e8f-6cca84c5311f" />
*Gambar 7. Urutan heading h1, h2, h3 pada halaman utama.*

### C. Bukti Formulir

<img width="1901" height="961" alt="image" src="https://github.com/user-attachments/assets/c3aec92b-6a1f-49ba-8016-ec29fa086776" />
*Gambar 8. Form Login*


<img width="1917" height="976" alt="image" src="https://github.com/user-attachments/assets/1b638ce6-2243-45af-bd18-8d5469505c08" />
*Gambar 9. Pendaftaran Seminar Peserta.*


<img width="1907" height="975" alt="image" src="https://github.com/user-attachments/assets/45adbf55-de35-4eb4-a87a-e26e959ddb62" />
*Gambar 10. Form tambah seminar.*

### D. Bukti Tata Letak Responsif

| Laptop (1366 px) | HP (375 px) |
|---|---|
| <img width="1218" height="916" alt="image" src="https://github.com/user-attachments/assets/aab359ab-5aba-4296-b5a8-0052e921c7f0" />|<img width="1220" height="911" alt="image" src="https://github.com/user-attachments/assets/5acd56a0-63eb-40ec-be62-42b7bce43729" />
|

*Gambar 12 dan 13. Katalog seminar: tiga kolom di 1366 px dan satu kolom di 375 px (lebar terlihat di bar DevTools).*

| Sidebar tertutup (HP) | Sidebar terbuka (HP) |
|---|---|
| <img width="1225" height="978" alt="image" src="https://github.com/user-attachments/assets/77fe996e-f3e0-4551-b696-a94d83701261" />| <img width="1221" height="977" alt="image" src="https://github.com/user-attachments/assets/19dda51c-318c-4b68-9539-afdddd2dccbd" />|

*Gambar 14 dan 15. Dashboard di 375 px: sidebar tersembunyi, lalu terbuka lewat tombol hamburger.*

### E. Database dan Keamanan

<img width="427" height="187" alt="image" src="https://github.com/user-attachments/assets/018cf856-fbb8-43b9-8873-fb7df666ca47" />

*Gambar 16. Lima tabel pada database `edumeet_db`.*



<img width="1917" height="970" alt="image" src="https://github.com/user-attachments/assets/1d1eb01a-dc1e-4b31-b723-a7f60cd01d7c" />

*Gambar 17. Peserta yang membuka halaman admin mendapat 403.*



## 11. Kesimpulan

Melalui project EduMeet, saya menerapkan HTML semantik pada struktur halaman, membuat formulir yang jelas dengan label dan pesan validasi, serta menyusun tata letak yang responsif. Setiap pilihan didasarkan pada fungsi dan kenyamanan pengguna: elemen semantik untuk struktur yang mudah dipahami, validasi untuk menuntun pengisian data, dan sidebar geser agar aplikasi tetap terbaca di layar kecil.

## 12. Cara Menjalankan Project

Syarat: PHP 8.3 atau lebih baru, Composer, dan MySQL (Laragon sudah menyediakan semuanya).

```bash
git clone https://github.com/cleodorabertafortuna-boop/EduMeet.git
cd EduMeet
composer install
copy .env.example .env        # di Linux/macOS: cp .env.example .env
php artisan key:generate
```

Buat database kosong `edumeet_db` (phpMyAdmin atau HeidiSQL), lalu ubah `.env`:

```env
APP_NAME=EduMeet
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

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka <http://127.0.0.1:8000>. Jika muncul error "require PHP >= 8.3", pastikan terminal memakai PHP dari Laragon (`php -v`). Alternatif database: impor `edumeet_db.sql` sebagai pengganti `migrate --seed`.

**Akun demo (hanya untuk lingkungan lokal)**

| Role | Email | Password |
|---|---|---|
| Admin | `admin@edumeet.test` | `Admin@EduMeet2026` |
| Peserta | `peserta@edumeet.test` | `Peserta@2026` |
