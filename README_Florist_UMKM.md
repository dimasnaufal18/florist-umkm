<div align="center">

# Florist UMKM

### Platform Manajemen dan Pemesanan Toko Bunga

Aplikasi web untuk membantu operasional toko bunga, mulai dari pengelolaan katalog produk hingga proses pemesanan dan pengiriman.

<br>

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Status-In%20Development-orange?style=for-the-badge)

<br>

**[Repository](https://github.com/dimasnaufal18/florist-umkm)**

</div>

---

## Tentang Project

**Florist UMKM** merupakan aplikasi berbasis web yang dikembangkan untuk mendukung digitalisasi operasional usaha toko bunga.

Aplikasi ini dirancang dengan sistem multi-role sehingga setiap pengguna memiliki akses dan tanggung jawab sesuai perannya.

Tujuan pengembangan project ini adalah menyediakan sistem yang terintegrasi untuk membantu pengelolaan produk, kategori, pesanan, pembayaran, serta proses pengiriman bunga.

## Fitur dan Modul

Aplikasi dirancang dengan empat jenis pengguna utama:

| Role | Tanggung Jawab |
|---|---|
| Admin | Mengelola dan memantau sistem |
| Florist | Mengelola katalog dan pesanan bunga |
| Courier | Menangani proses pengiriman |
| Customer | Melakukan pemesanan produk |

### Modul Aplikasi

- [x] Autentikasi Login dan Register
- [x] Role-Based Access Control
- [x] Dashboard berdasarkan Role
- [x] Manajemen Kategori (CRUD)
- [ ] Manajemen Katalog Produk
- [ ] Manajemen Zona Pengiriman
- [ ] Manajemen Pesanan
- [ ] Manajemen Pembayaran
- [ ] Proses Pengiriman
- [ ] Riwayat dan Status Pesanan

*Checklist menunjukkan progres implementasi, bukan sekadar rancangan fitur.*

## Tech Stack

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3 | Backend programming |
| Laravel 13 | Web application framework |
| MySQL 8.4 | Relational database |
| Vite | Frontend asset bundling |
| JavaScript | Frontend scripting |
| CSS | Interface styling |
| Composer | PHP dependency management |
| NPM | JavaScript dependency management |

## Struktur Project

```text
florist-umkm/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
└── vite.config.js
```

## Instalasi dan Konfigurasi

Ikuti langkah berikut untuk menjalankan project di lingkungan lokal.

### 1. Clone Repository

```bash
git clone https://github.com/dimasnaufal18/florist-umkm.git

cd florist-umkm
```

### 2. Install Dependencies

```bash
composer install

npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat database MySQL dengan nama:

```text
florist_umkm
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=florist_umkm
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL lokal.

### 6. Jalankan Migration

```bash
php artisan migrate
```

### 7. Buat Storage Link

```bash
php artisan storage:link
```

### 8. Jalankan Aplikasi

Buka dua terminal.

**Terminal 1 — Laravel:**

```bash
php artisan serve
```

**Terminal 2 — Vite:**

```bash
npm run dev
```

Akses aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Status Pengembangan

Project ini masih dalam tahap pengembangan aktif.

Pengembangan dilakukan secara bertahap, dimulai dari autentikasi, manajemen pengguna, dashboard, dan modul pengelolaan data hingga proses transaksi dan pengiriman.

## Kontribusi

Project ini dikembangkan secara bertahap. Saran, masukan, dan ide pengembangan sangat terbuka untuk membantu meningkatkan kualitas aplikasi.

## Developer

<div align="center">

**Mhd Dimas Naufal**

[GitHub](https://github.com/dimasnaufal18)

</div>

---

<div align="center">

Made with Laravel

**Florist UMKM — Digitalisasi Usaha Toko Bunga**

</div>
