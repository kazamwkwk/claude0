# Catatan lanjutan (repo kazamwkwk/claude0, Toko Thrift Laravel)

## Permintaan
Perbaiki program dan miripkan dengan tugas teman (thrift.zip), TANPA ulasan, payment gateway, ongkir.
Pembayaran: pembeli pilih metode, admin konfirmasi manual. Kirim hanya file yang berubah.

## Sudah selesai
- Folder tests/Unit ditambahkan (php artisan test sebelumnya tidak jalan)
- Master Ukuran & Kondisi Barang, dipakai di form pakaian, katalog, filter
- Status pesanan: Menunggu Konfirmasi > Diproses > Dikirim > Selesai / Dibatalkan (stok kembali)
- Laporan penjualan + unduh CSV; dashboard hanya menghitung pendapatan yang sah

- Desain sendiri (TIDAK meniru teman): putih salju, biru, ungu; tanpa hero gelap; filter katalog di samping; menu admin di atas
- Login admin terpisah di /admin/login (/login hanya untuk pembeli)

## Cara pasang
1. Timpa folder proyek dengan isi ZIP
2. php artisan migrate
3. npm run build
4. php artisan test

## Belum / belum dicek
- Diuji dengan SQLite, belum MySQL
- Tampilan dicek di browser untuk beranda, login admin, dashboard; halaman lain belum dilihat
- Nama toko di header mengikuti APP_NAME di .env
