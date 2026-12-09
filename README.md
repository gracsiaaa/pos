# POS Retail — Aplikasi Point of Sale

Aplikasi Point of Sale (POS) retail berbasis web menggunakan **Laravel**, **MySQL**, **Blade**, **Tailwind CSS**, **Alpine.js**, dan **Chart.js**. Mendukung manajemen produk, kategori, supplier, penyesuaian & riwayat stok, kasir POS, transaksi masuk/keluar kas, laporan penjualan & keuntungan, serta manajemen user berbasis role (`Admin`, `Kasir`, `Owner`).

---

## Prasyarat Sistem

Pastikan perangkat sudah terinstal:

- **PHP** >= 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`)
- **Composer**
- **Node.js** & **NPM**
- **MySQL** (misal melalui Laragon / XAMPP / MySQL Server)

---

## Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/gracsiaaa/pos.git
cd pos
```

### 2. Install Dependency PHP & JavaScript

```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

*(Di Windows CMD: `copy .env.example .env`)*

Buka file `.env` dan sesuaikan koneksi database MySQL Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_db
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `pos_db` sudah dibuat di MySQL sebelum menjalankan migrasi.

### 4. Generate App Key & Storage Link

```bash
php artisan key:generate
php artisan storage:link
```

### 5. Migrasi Database & Seeder Data Awal

```bash
php artisan migrate --seed
```

Perintah ini akan membuat seluruh tabel serta mengisi data awal (role, user, kategori, supplier, produk, transaksi contoh, dan arus kas).

### 6. Build Asset Frontend

Untuk mode produksi:

```bash
npm run build
```

*(Atau gunakan `npm run dev` pada terminal terpisah saat pengembangan).*

### 7. Jalankan Server Lokal

```bash
php artisan serve
```

Buka browser dan akses: **`http://127.0.0.1:8000`**

---

## Akun Demo (Hasil Seeder)

| Role | Email | Password | Halaman Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@pos.com` | `password` | Terminal POS (dengan akses penuh ke Dashboard Admin) |
| **Kasir** | `kasir@pos.com` | `password` | Terminal POS |
| **Owner** | `owner@pos.com` | `password` | Dashboard & Laporan |

---

## Menjalankan Pengujian (Testing)

```bash
php artisan test
```
