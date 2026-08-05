# 🗺️ ExploreID - Portal Destinasi Wisata Indonesia

ExploreID adalah aplikasi web portal pariwisata yang dirancang untuk memperkenalkan dan mempromosikan keindahan berbagai destinasi wisata di Indonesia. Pengguna dapat mencari, menyaring berdasarkan kategori dan provinsi, serta melihat detail informasi destinasi wisata lengkap dengan harga tiket, jam buka, dan peta lokasi. Aplikasi ini juga dilengkapi dengan panel administrasi untuk mengelola konten destinasi secara dinamis.

---

## 📸 Screenshots

Ganti gambar di bawah ini dengan screenshot aplikasi Anda di folder `/public/screenshots/`:

### 🏠 Beranda (Home Page)

![Beranda](public/screenshots/home.png)
_Tampilan utama ExploreID yang menyajikan rekomendasi wisata terbaik di Indonesia._

### 🔍 Katalog & Filter Destinasi

![Katalog](public/screenshots/destinations.png)
_Pencarian interaktif dengan filter berdasarkan Provinsi dan Kategori Wisata._

### 🔒 Admin Dashboard

![Login Admin](public/screenshots/dashboard_admin.png)
_Halaman dashboard admin untuk mengelola data destinasi pariwisata._

---

## ✨ Fitur Utama

### 🌐 Sisi Pengguna (Frontend)

- **Pencarian Destinasi**: Cari tempat wisata impian berdasarkan nama atau lokasi.
- **Penyaringan Pintar**: Saring artikel wisata berdasarkan **Kategori** (Pantai, Gunung, Sejarah, Religi, dll.) dan **Provinsi**.
- **Detail Destinasi**: Halaman komprehensif menampilkan deskripsi, harga tiket masuk, jam operasional, foto pendukung, serta tautan navigasi langsung ke Google Maps.
- **Halaman Tambahan**: Halaman Tentang Kami (_About_) dan Kontak (_Contact_).

### 🛠️ Sisi Admin (Dashboard)

- **CRUD Tempat Wisata**: Kelola info destinasi lengkap dengan unggah foto dan koordinat maps.
- **CRUD Kategori & Provinsi**: Fleksibilitas untuk menambah wilayah administrasi pariwisata baru.
- **Manajemen Profil**: Halaman untuk merubah nama admin, email, dan memperbarui kata sandi.

---

## 💻 Tech Stack

Aplikasi ini dibangun menggunakan teknologi modern berikut:

- **Framework**: [Laravel 11.x](https://laravel.com)
- **Frontend / Styling**: [Tailwind CSS](https://tailwindcss.com) & [Alpine.js](https://alpinejs.dev)
- **Autentikasi**: Laravel Breeze
- **Database**: MySQL
- **Assets Bundler**: Vite

---

## ⚙️ Persyaratan Sistem

Pastikan perangkat Anda sudah terinstal:

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL Server

---

## 🚀 Jalur Instalasi & Setup

Ikuti langkah-langkah berikut untuk menjalankan project di komputer lokal Anda:

### 1. Clone Repository

```bash
git clone https://github.com/username/exploreid.git
cd exploreid
```

### 2. Instalasi Dependensi PHP & JavaScript

```bash
# Install PHP dependencies
composer install

# Install JS dependencies
npm install
```

### 3. Konfigurasi Environment (`.env`)

Salin file `.env.example` menjadi `.env` lalu sesuaikan konfigurasi database Anda.

```bash
cp .env.example .env
```

Sesuaikan bagian ini di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

_Catatan: Pastikan Anda telah membuat database kosong di MySQL dengan nama yang sesuai._

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migrasi dan Database Seeding

Jalankan perintah ini untuk membuat struktur tabel dan mengisi data instan awal (Provinsi, Kategori, Destinasi Populer, dan User Admin):

```bash
php artisan migrate --seed
```

### 6. Hubungkan Storage Link

Penting agar gambar destinasi yang disisipkan oleh admin dapat diakses di sisi publik:

```bash
php artisan storage:link
```

### 7. Menjalankan Server Lokal

Jalankan server Laravel dan compiler aset JavaScript/CSS secara bersamaan di terminal terpisah:

**Terminal 1 (Laravel Server):**

```bash
php artisan serve
```

**Terminal 2 (Vite Server):**

```bash
npm run dev
```

Buka browser Anda dan akses aplikasi di: `http://127.0.0.1:8000`

---

## 🔑 Akun Login Default Admin

Setelah melakukan seeding, Anda dapat masuk ke dashboard admin melalui link `http://127.0.0.1:8000/login` dengan akun default berikut:

- **Username / Email**: `admin@exploreid.id`
- **Kata Sandi**: `admin123`
