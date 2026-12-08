<?php

namespace Database\Seeders;

use App\Models\KategoriPakaian;
use App\Models\MetodePembayaran;
use App\Models\Pakaian;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'user_username' => 'admin',
            'user_password' => 'admin123',
            'user_fullname' => 'Admin Toko Thrift',
            'user_email' => 'admin@thrift.test',
            'user_nohp' => '081234567890',
            'user_alamat' => 'Jl. Veteran No. 1, Kota Malang',
            'user_level' => 'Admin',
        ]);

        // Akun Pengguna contoh
        $budi = User::create([
            'user_username' => 'budi',
            'user_password' => 'password',
            'user_fullname' => 'Budi Santoso',
            'user_email' => 'budi@thrift.test',
            'user_nohp' => '082233445566',
            'user_alamat' => 'Jl. Soekarno Hatta No. 25, Kota Malang',
            'user_level' => 'Pengguna',
        ]);

        MetodePembayaran::create([
            'metode_pembayaran_user_id' => $budi->user_id,
            'metode_pembayaran_jenis' => 'DANA',
            'metode_pembayaran_nomor' => '082233445566',
        ]);
        MetodePembayaran::create([
            'metode_pembayaran_user_id' => $budi->user_id,
            'metode_pembayaran_jenis' => 'COD',
            'metode_pembayaran_nomor' => null,
        ]);

        // Kategori & pakaian
        $data = [
            'Baju' => [
                ['Kemeja Flanel Kotak Merah', 65000, 8],
                ['Kaos Band Vintage Hitam', 75000, 5],
                ['Kemeja Denim Washed', 85000, 4],
                ['Polo Shirt Navy', 55000, 10],
            ],
            'Celana' => [
                ['Celana Jeans Levis 501', 150000, 3],
                ['Celana Cargo Army', 95000, 6],
                ['Celana Chino Khaki', 80000, 7],
            ],
            'Jaket' => [
                ['Jaket Bomber Olive', 175000, 4],
                ['Jaket Denim Oversize', 165000, 2],
                ['Hoodie Zip Abu-abu', 110000, 9],
            ],
            'Rok' => [
                ['Rok Plisket Krem', 70000, 5],
                ['Rok Jeans Mini', 60000, 6],
            ],
            'Aksesoris' => [
                ['Topi Baseball Vintage', 40000, 12],
                ['Syal Rajut Wol', 35000, 8],
            ],
        ];

        foreach ($data as $namaKategori => $daftar) {
            $kategori = KategoriPakaian::create(['kategori_pakaian_nama' => $namaKategori]);

            foreach ($daftar as [$nama, $harga, $stok]) {
                Pakaian::create([
                    'pakaian_kategori_pakaian_id' => $kategori->kategori_pakaian_id,
                    'pakaian_nama' => $nama,
                    'pakaian_harga' => $harga,
                    'pakaian_stok' => $stok,
                    'pakaian_gambar_url' => 'images/placeholder-pakaian.svg',
                ]);
            }
        }
    }
}
