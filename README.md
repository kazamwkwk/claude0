# Toko Thrift (Final Project Modul 10)

Website Toko Thrift (Kota Malang) dengan Laravel 13 + Tailwind CSS. Database: **s-thrift** (MySQL), struktur mengikuti PDM.

## Cara menjalankan

1. Buat database kosong bernama `s-thrift` di MySQL (phpMyAdmin / HeidiSQL).
2. Cek kredensial di `.env` (default: `DB_USERNAME=root`, `DB_PASSWORD=` kosong).
3. Jalankan di terminal pada folder project:

```bash
npm install
npm run build        # atau: npm run dev
php artisan migrate:fresh --seed
php artisan serve
```

Buka http://localhost:8000

## Akun contoh

| Level    | Username | Password   |
|----------|----------|------------|
| Admin    | admin    | admin123   |
| Pengguna | budi     | password   |

## Fitur

- **Publik**: katalog pakaian (cari + filter kategori), detail pakaian.
- **Pengguna**: registrasi/login, keranjang, checkout (satu pembelian bisa banyak pakaian), riwayat pembelian, CRUD metode pembayaran (DANA/OVO/BCA/COD), pengaturan akun (profil, password, foto profil).
- **Admin** (`/admin`): dashboard, CRUD pakaian (upload gambar), CRUD kategori, data pembelian + detail, data pengguna.
- Responsive untuk mobile dan desktop.

Upload gambar disimpan di `public/uploads` (tidak perlu `storage:link`).

## Tes

```bash
php artisan test
```

## Catatan penting

- **PHP >= 8.4** wajib (Laravel 13 + Symfony 8.1 menggunakan fitur PHP 8.4). Di Laragon pilih PHP 8.4.x.
- Setelah extract, jalankan:
  ```bash
  npm install
  npm run build
  php artisan migrate:fresh --seed
  php artisan serve
  ```
- Folder `storage/framework/views` dan `storage/framework/cache/data` harus ada dan writable.
- Upload gambar disimpan di `public/uploads`.
