# Sistem Inventaris Toko Kecil

Aplikasi web sederhana untuk mengelola stok barang di toko kecil, dibangun dengan **PHP** dan **Laravel**. Proyek ini dibuat bertahap sebagai bahan belajar Laravel.

## Fitur

- Login dan logout admin, dengan halaman yang dilindungi middleware
- Dashboard berisi ringkasan jumlah barang, kategori, barang stok menipis, dan aktivitas stok terbaru
- CRUD kategori (kategori yang masih dipakai barang tidak bisa dihapus)
- CRUD barang, terhubung ke kategori
- Pencatatan stok masuk dan stok keluar, stok tidak bisa menjadi minus
- Riwayat seluruh pergerakan stok
- Laporan barang dengan stok menipis, dengan filter kategori dan tombol cetak (bisa disimpan sebagai PDF)

## Teknologi

| Bagian | Keterangan |
|---|---|
| Bahasa | PHP 8.2+ |
| Framework | Laravel |
| Tampilan | Blade dan Bootstrap 5 (lewat CDN) |
| Database | MySQL |
| Dependency manager | Composer |


Kedua API gratis dan tidak membutuhkan API key.

## Menjalankan Proyek

- PHP 8.2 atau lebih baru
- Composer
- MySQL (bisa lewat XAMPP atau Laragon)
- Git

1. Clone repositori ini:
```bash
git clone https://github.com/ibrohimubarok/inventaris-toko.git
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

7. Buat akun admin:
 
   ```bash
   php artisan db:seed --class=AdminSeeder
   ```
 
8. Jalankan server pengembangan:
```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Rencana Struktur Database
 
| Tabel | Fungsi | Kolom utama |
|---|---|---|
| `users` | Akun admin untuk login | `name`, `email`, `password` |
| `categories` | Kategori barang | `name` (unik), `description` |
| `items` | Data barang dan saldo stok | `category_id`, `code` (unik), `name`, `price`, `stock`, `min_stock` |
| `stock_movements` | Riwayat stok masuk dan keluar | `item_id`, `type` (`in`/`out`), `quantity`, `note` |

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

## Pengembangan Lanjutan
 
Ide yang belum dikerjakan:
 
- [ ] Barang nonaktif atau soft delete, untuk barang yang sudah tidak dijual
- [ ] Pencarian barang
- [ ] Pesan validasi berbahasa Indonesia
- [ ] Filter riwayat stok berdasarkan tanggal dan barang
- [ ] Ekspor laporan ke Excel
- [ ] Beberapa peran pengguna (admin dan staf)
- [ ] Pengujian otomatis (feature test)
