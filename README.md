# PORTOFOLIOKU

Website portofolio pribadi berbasis Laravel yang dirancang untuk menampilkan profil profesional, pengalaman, pendidikan, keahlian, proyek, sertifikat, artikel, layanan, CV, dan informasi kontak.

Aplikasi memiliki dua bagian utama:

- **Halaman publik**, yang dapat dilihat oleh semua pengunjung.
- **Dashboard administrator**, yang digunakan untuk mengelola seluruh isi portofolio.

Repository:

```text
https://github.com/ridho03/portofolioku
```

---

## Tentang Proyek

PORTOFOLIOKU merupakan website portofolio profesional milik **Ridho Setiawan**, lulusan S-1 Teknik Elektro konsentrasi Komputer dari Universitas Sumatera Utara.

Website ini berfokus pada bidang:

- Teknik Elektro
- Embedded Systems
- Internet of Things
- Komunikasi Data
- Laravel Web Development
- Integrasi perangkat keras dan perangkat lunak

Website dibuat untuk memperkenalkan kemampuan, pengalaman, dan proyek kepada HRD, perusahaan, klien, maupun calon mitra kerja.

---

## Fitur Utama

### Halaman Publik

- Beranda profesional
- Tentang saya
- Pengalaman kerja dan organisasi
- Riwayat pendidikan
- Skills dan kategori skills
- Daftar proyek
- Detail proyek
- Galeri gambar proyek
- Sertifikat dan penghargaan
- Layanan
- Artikel atau blog
- Detail artikel
- Formulir kontak
- Unduh Curriculum Vitae
- Tautan LinkedIn, GitHub, email, dan WhatsApp
- Halaman error 403, 404, 419, 429, 500, dan 503

### Dashboard Administrator

- Login administrator
- Manajemen profil
- Manajemen pengalaman
- Manajemen pendidikan
- Manajemen kategori skill
- Manajemen skills
- Manajemen kategori proyek
- Manajemen proyek
- Manajemen galeri proyek
- Manajemen sertifikat
- Manajemen layanan
- Manajemen kategori artikel
- Manajemen artikel
- Manajemen pesan kontak
- Manajemen media sosial
- Upload dan penggantian CV
- Pengaturan website
- Statistik sederhana
- Pencarian, filter, dan pagination

### UI dan Interaksi

- Dark mode sebagai tema utama
- Desain responsif untuk desktop, tablet, dan HP
- Hover effect
- Smooth scrolling
- Menu navigasi aktif
- Scroll animation
- Tombol kembali ke atas
- Loading state pada formulir
- Preview gambar sebelum upload
- Notifikasi berhasil dan gagal
- Validasi form berbahasa Indonesia
- Konfirmasi sebelum menghapus data

### SEO dan Optimasi

- Meta title dan description
- Canonical URL
- Open Graph metadata
- Twitter Card
- JSON-LD structured data
- Sitemap XML
- Favicon
- Friendly URL menggunakan slug
- Lazy loading gambar
- Vite production build
- Halaman error khusus

---

## Teknologi yang Digunakan

### Backend

- PHP 8.4
- Laravel 13
- Laravel Eloquent ORM
- Laravel Blade
- Laravel Authentication
- Laravel Middleware
- Laravel Storage

### Frontend

- HTML5
- CSS3
- Tailwind CSS
- JavaScript
- Livewire
- Flux UI
- Vite

### Database

- MySQL
- MariaDB

### Development Tools

- Composer
- Node.js
- npm
- Git
- GitHub
- XAMPP
- Laravel Herd
- Visual Studio Code

---

## Persyaratan Sistem

Pastikan perangkat telah memiliki:

```text
PHP >= 8.4.1
Composer
Node.js
npm
MySQL atau MariaDB
Git
```

Periksa versi PHP:

```bash
php -v
```

Periksa Composer:

```bash
composer --version
```

Periksa Node.js dan npm:

```bash
node -v
npm -v
```

---

## Instalasi Lokal

### 1. Clone repository

```bash
git clone https://github.com/ridho03/portofolioku.git
```

Masuk ke folder proyek:

```bash
cd portofolioku
```

### 2. Instal dependency PHP

```bash
composer install
```

### 3. Instal dependency frontend

```bash
npm install
```

### 4. Salin file environment

Pada Windows CMD:

```cmd
copy .env.example .env
```

Atau salin manual file:

```text
.env.example
```

menjadi:

```text
.env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Buat database

Buat database MySQL dengan nama:

```text
portofolioku
```

Contoh konfigurasi `.env`:

```env
APP_NAME=PORTOFOLIOKU
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portofolioku
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password database dengan konfigurasi komputer masing-masing.

### 7. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Seeder akan membuat data awal yang diperlukan oleh aplikasi.

### 8. Buat symbolic link storage

```bash
php artisan storage:link
```

Perintah ini diperlukan agar gambar profil, gambar proyek, sertifikat, dan file CV dapat diakses dari browser.

### 9. Build asset frontend

Untuk mode pengembangan:

```bash
npm run dev
```

Untuk production build:

```bash
npm run build
```

### 10. Jalankan aplikasi

```bash
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

---

## Akses Administrator

Halaman administrator dapat dibuka melalui:

```text
http://127.0.0.1:8000/admin
```

atau:

```text
http://127.0.0.1:8000/login
```

Pengunjung umum tidak perlu login dan hanya dapat melihat halaman publik.

Akun administrator dibuat melalui seeder atau database lokal. Untuk alasan keamanan, informasi email dan password administrator tidak dicantumkan di repository publik.

Setelah instalasi, segera ubah:

- Nama administrator
- Email login
- Password administrator

Jangan menggunakan password default pada server production.

---

## Struktur Folder Penting

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   └── Frontend/
│   ├── Middleware/
│   └── Requests/
├── Models/
└── Providers/

database/
├── factories/
├── migrations/
└── seeders/

resources/
├── css/
├── js/
└── views/
    ├── admin/
    ├── components/
    ├── errors/
    ├── frontend/
    ├── layouts/
    └── pages/

routes/
├── web.php
└── console.php

storage/
├── app/public/
├── framework/
└── logs/

public/
├── build/
├── favicon.svg
└── index.php
```

---

## Data Utama

Aplikasi menggunakan tabel berikut:

```text
users
profiles
experiences
educations
skill_categories
skills
project_categories
projects
project_images
certificates
services
article_categories
articles
contact_messages
social_links
resumes
settings
visitor_logs
```

Beberapa relasi utama:

```text
SkillCategory 1 --- N Skills
ProjectCategory 1 --- N Projects
Project 1 --- N ProjectImages
ArticleCategory 1 --- N Articles
```

---

## Upload File

Aplikasi mendukung upload:

- Foto profil
- Foto sampul
- Thumbnail proyek
- Galeri proyek
- Gambar sertifikat
- Thumbnail artikel
- File CV dalam format PDF

File disimpan melalui Laravel Storage pada:

```text
storage/app/public
```

Pastikan symbolic link telah dibuat:

```bash
php artisan storage:link
```

---

## Menjalankan Pengujian

Jalankan seluruh test:

```bash
php artisan test
```

Periksa route:

```bash
php artisan route:list
```

Periksa kompilasi Blade:

```bash
php artisan view:cache
```

Bersihkan kembali cache view saat pengembangan:

```bash
php artisan view:clear
```

Build asset:

```bash
npm run build
```

---

## Membersihkan Cache

Jika perubahan tidak langsung terlihat:

```bash
php artisan optimize:clear
```

Perintah tersebut membersihkan:

- Config cache
- Route cache
- View cache
- Application cache
- Compiled files

Setelah itu refresh browser menggunakan:

```text
Ctrl + F5
```

---

## Konfigurasi Production

Saat aplikasi akan dipasang ke hosting, ubah `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainanda.com
```

Kemudian jalankan:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

Pastikan folder berikut dapat ditulis oleh server:

```text
storage
bootstrap/cache
```

---

## Keamanan

Beberapa perlindungan yang digunakan:

- Authentication administrator
- Middleware administrator
- CSRF protection
- Password hashing
- Form Request validation
- Pembatasan tipe dan ukuran file
- Laravel Storage
- Rate limiting
- Sanitasi input
- Registrasi publik dinonaktifkan
- Halaman error khusus
- Header keamanan production

Jangan pernah mengunggah file berikut ke GitHub:

```text
.env
vendor/
node_modules/
storage/logs/
database backup
file SQL
folder backup lokal
```

---

## Git dan GitHub

Untuk menyimpan perubahan:

```bash
git add .
git commit -m "Jelaskan perubahan yang dilakukan"
git push
```

Contoh:

```bash
git add .
git commit -m "Perbaiki tampilan login administrator"
git push
```

Periksa file sebelum commit:

```bash
git status
```

Pastikan `.env`, database, dan file rahasia tidak ikut terunggah.

---

## Backup Database

Database tidak disimpan di repository GitHub.

Contoh backup database melalui Windows CMD:

```cmd
C:\xampp\mysql\bin\mysqldump.exe -u root -p portofolioku > "%USERPROFILE%\Documents\portofolioku_database_backup.sql"
```

Simpan file database pada penyimpanan pribadi seperti Google Drive atau hard disk eksternal.

Jangan mengunggah database ke repository publik karena dapat berisi:

- Email administrator
- Pesan pengunjung
- Nomor telepon
- Informasi pribadi
- Data login

---

## Status Proyek

```text
Status: Final Candidate
Versi: 1.0.0
```

Fitur inti website telah selesai. Tahap berikutnya adalah pengujian akhir, pengisian seluruh data portofolio, dan deployment ke hosting.

---

## Pengembang

**Ridho Setiawan**

Bidang:

```text
Electrical Engineering
Embedded Systems
Internet of Things
Laravel Web Development
```

Repository GitHub:

```text
https://github.com/ridho03/portofolioku
```

---

## Lisensi

Proyek ini dibuat sebagai website portofolio pribadi.

Seluruh desain, data pribadi, gambar, dan isi portofolio merupakan milik pengembang. Penggunaan ulang bagian tertentu dari source code harus tetap memperhatikan lisensi package dan library yang digunakan.
