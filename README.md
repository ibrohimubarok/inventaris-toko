# Sistem Inventaris Toko Kecil

Aplikasi web sederhana untuk mengelola stok barang di toko kecil, dibangun dengan **PHP** dan **Laravel**.

## Fitur

- Login admin
- CRUD kategori
- CRUD barang
- Pencatatan stok masuk
- Pencatatan stok keluar
- Laporan barang dengan stok menipis

## Teknologi

| Bagian | Keterangan |
|---|---|
| Bahasa | PHP 8.2+ |
| Framework | Laravel |
| Database | MySQL |
| Dependency manager | Composer |


Kedua API gratis dan tidak membutuhkan API key.

## Menjalankan Proyek

Prasyarat: PHP 8.2 atau lebih baru, Composer, MySQL.

1. Clone repositori ini:
```bash
git clone https://github.com/USERNAME/inventaris-toko.git
cd inventaris-toko
```
 
2. Pasang dependensi:
```bash
composer install
```
 
3. Salin file environment dan buat application key:
```bash
cp .env.example .env
php artisan key:generate
```
 
4. Buat database kosong di MySQL:
```sql
CREATE DATABASE inventaris_toko;
```
 
5. Atur koneksi database di file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_toko
DB_USERNAME=root
DB_PASSWORD=
```
 
6. Jalankan migration:
```bash
php artisan migrate
```
 
7. Jalankan server pengembangan:
```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Rencana Struktur Database
 
| Tabel | Fungsi |
|---|---|
| `users` | Akun admin untuk login |
| `categories` | Kategori barang |
| `items` | Data barang dan jumlah stok |
| `stock_movements` | Riwayat stok masuk dan keluar |

## Roadmap

- [x] Tahap 1: Setup proyek Laravel dan koneksi database
- [x] Tahap 2: Login admin (autentikasi dan middleware)
- [ ] Tahap 3: CRUD kategori
- [ ] Tahap 4: CRUD barang
- [ ] Tahap 5: Stok masuk dan keluar
- [ ] Tahap 6: Laporan stok menipis

## Struktur Folder Penting
 
```
inventaris-toko/
├── app/
│   ├── Http/Controllers/   # Logika aplikasi
│   └── Models/             # Model database
├── database/
│   └── migrations/         # Struktur tabel
├── resources/views/        # Tampilan (Blade)
├── routes/web.php          # Daftar URL aplikasi
└── .env                    # Konfigurasi lokal (jangan di-commit)
```
