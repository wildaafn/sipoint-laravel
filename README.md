# Sipoint 2.0

Sipoint 2.0 adalah aplikasi manajemen data sekolah yang dirancang khusus untuk **SMK Islam 1 Blitar**. Aplikasi ini berfokus pada pengelolaan data kelas, tingkat, dan jurusan dengan antarmuka yang modern dan responsif.

## Fitur Utama

- **Manajemen Kelas**: Kelola data kelas dengan informasi tingkat (X, XI, XII) dan jurusan (DPIB, TITL, TKR, TSM, TPM, TKJ).
- **Role-Based Access Control (RBAC)**: Pengaturan hak akses pengguna menggunakan Spatie Laravel Permission.
- **Ekspor & Impor Data**: Kemudahan dalam mengelola data dalam jumlah besar melalui integrasi Excel (Maatwebsite/Excel).
- **Antarmuka Modern**: Dibangun dengan Laravel Breeze, Tailwind CSS, dan Vite untuk pengalaman pengguna yang mulus.
- **Keamanan**: Implementasi praktik keamanan terbaik untuk melindungi data sekolah.

## Prasyarat

Sebelum menginstal, pastikan Anda telah memiliki dependensi berikut:

- PHP 8.2 atau lebih baru
- Composer
- Node.js & NPM
- MySQL/MariaDB

## Cara Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek di lingkungan lokal Anda:

1. **Clone Repositori**
   ```bash
   git clone https://github.com/wildaafn/sipoint-laravel.git
   cd sipoint-laravel
   ```

2. **Instal Dependensi PHP**
   ```bash
   composer install
   ```

3. **Instal Dependensi JavaScript**
   ```bash
   npm install
   ```

4. **Konfigurasi Lingkungan (`.env`)**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan sesuaikan konfigurasi database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=username_anda
   DB_PASSWORD=password_anda
   ```

5. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

6. **Migrasi dan Seed Database**
   ```bash
   php artisan migrate --seed
   ```

7. **Build Aset**
   Gunakan perintah berikut untuk membangun aset (Vite):
   ```bash
   npm run build
   ```
   Atau jalankan server pengembangan:
   ```bash
   npm run dev
   ```

8. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```

Aplikasi sekarang dapat diakses melalui `http://localhost:8000`.

## Keamanan

File `.env` **tidak disertakan** dalam repositori GitHub demi alasan keamanan. Pastikan untuk selalu menjaga kerahasiaan `APP_KEY` dan kredensial database Anda. Jangan pernah mengunggah file `.env` ke kendali versi.

## Tim Pengembang

Proyek ini dikembangkan oleh:
- **WildaAfn**
- **Binosbiter**

**SMK ISLAM 1 BLITAR**

## Lisensi

Proyek ini dikembangkan untuk kebutuhan internal SMK Islam 1 Blitar.
