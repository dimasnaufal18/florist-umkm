 <div align="center">

# Florist UMKM

### Platform Manajemen dan Pemesanan Toko Bunga

Aplikasi web untuk membantu digitalisasi operasional toko bunga, mulai dari pengelolaan kategori dan katalog produk hingga pemesanan, pembayaran, dan pengiriman.

<br>

![Version](https://img.shields.io/badge/Version-1.1.0-2563EB?style=for-the-badge)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

<br>

**[Repository](https://github.com/dimasnaufal18/florist-umkm)**

</div>

---

## Informasi Versi

| Informasi | Keterangan |
|---|---|
| Nama Aplikasi | Florist UMKM |
| Versi Saat Ini | **v1.1.0** |
| Status | Active Development |
| Framework | Laravel 13 |
| Database | MySQL 8.4 |

Versi **v1.1.0** merupakan pembaruan yang berfokus pada pengembangan operasional utama toko bunga. Pada versi ini, sistem telah dilengkapi dengan pengelolaan katalog produk, zona pengiriman, pesanan, serta pembayaran.

Project akan terus dikembangkan secara bertahap melalui penambahan fitur, penyempurnaan antarmuka, dan peningkatan fungsionalitas aplikasi.

Perubahan setiap versi dicatat pada bagian [Riwayat Versi](#riwayat-versi).

## Tentang Project

**Florist UMKM** merupakan aplikasi berbasis web yang dikembangkan untuk mendukung digitalisasi operasional usaha toko bunga.

Aplikasi dirancang menggunakan sistem multi-role. Setiap pengguna memiliki akses dan tanggung jawab sesuai perannya, yaitu Admin, Florist, Courier, dan Customer.

Sistem ini dikembangkan untuk mengintegrasikan pengelolaan data produk, kategori, pesanan, pembayaran, dan proses pengiriman dalam satu aplikasi.

## Role Pengguna

| Role | Tanggung Jawab |
|---|---|
| Admin | Mengelola dan memantau sistem |
| Florist | Mengelola katalog dan pesanan bunga |
| Courier | Menangani proses pengiriman |
| Customer | Melihat produk dan melakukan pemesanan |

## Fitur dan Modul

### Fitur yang Telah Diimplementasikan

- [x] Autentikasi Login dan Register
- [x] Role-Based Access Control
- [x] Dashboard berdasarkan Role
- [x] Manajemen Kategori (Create, Read, Update, Delete)
- [x] Upload dan pengelolaan gambar kategori
- [x] Manajemen Katalog Produk (CRUD)
- [x] Manajemen Zona Pengiriman (CRUD)
- [x] Manajemen Pesanan
- [x] Pengelolaan Status Pesanan
- [x] Manajemen Pembayaran
- [x] Verifikasi dan Penolakan Pembayaran
- [x] Riwayat Pembayaran
- [x] Integrasi Navigasi Dashboard Admin

### Modul Pengembangan Berikutnya

- [ ] Penyempurnaan Proses Pengiriman
- [ ] Dashboard dan Laporan Operasional
- [ ] Penyempurnaan Riwayat dan Pelacakan Pesanan
- [ ] Pengujian dan penyempurnaan sistem secara menyeluruh

> Daftar fitur akan diperbarui mengikuti perkembangan implementasi pada setiap versi.

## Tech Stack

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3 | Backend programming |
| Laravel 13 | Web application framework |
| MySQL 8.4 | Relational database |
| Vite | Frontend asset bundling |
| JavaScript | Frontend scripting |
| CSS | Styling antarmuka |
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
│       ├── dashboards/
│       ├── delivery-zones/
│       ├── orders/
│       ├── payments/
│       └── products/
│
├── routes/
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
└── vite.config.js
```

## Instalasi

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

## Pengujian

Untuk menjalankan automated test:

```bash
php artisan test
```

## Riwayat Versi

| Versi | Keterangan | Status |
|---|---|---|
| **v1.1.0** | Pengembangan katalog produk, zona pengiriman, manajemen pesanan, pembayaran, dan verifikasi pembayaran | Latest |
| **v1.0.0** | Rilis awal: autentikasi, role pengguna, dashboard, dan manajemen kategori | Previous |

## Skema Penomoran Versi

Project menggunakan pola penomoran versi:

`MAJOR.MINOR.PATCH`

- **MAJOR** — perubahan besar atau pembaruan yang berdampak pada sistem.
- **MINOR** — penambahan fitur baru.
- **PATCH** — perbaikan bug dan penyempurnaan kecil.

Contoh: `v1.0.0` → `v1.1.0` → `v1.1.1` → `v2.0.0`.

## Kontribusi dan Pengembangan

Florist UMKM masih dikembangkan secara bertahap. Setiap pembaruan diarahkan untuk meningkatkan fungsionalitas, keamanan, dan kemudahan penggunaan aplikasi.

Masukan dan saran pengembangan sangat terbuka.

## Developer

<div align="center">

**Tim MIO**

[GitHub](https://github.com/dimasnaufal18)

</div>

---

<div align="center">

**Florist UMKM v1.1.0**

Digitalisasi Usaha Toko Bunga

</div>
