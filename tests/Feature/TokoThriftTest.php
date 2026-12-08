<?php

use App\Models\KategoriPakaian;
use App\Models\Pakaian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function buatPakaian(int $stok = 5): Pakaian
{
    $kategori = KategoriPakaian::create(['kategori_pakaian_nama' => 'Baju']);

    return Pakaian::create([
        'pakaian_kategori_pakaian_id' => $kategori->kategori_pakaian_id,
        'pakaian_nama' => 'Kemeja Tes',
        'pakaian_harga' => 50000,
        'pakaian_stok' => $stok,
        'pakaian_gambar_url' => 'images/placeholder-pakaian.svg',
    ]);
}

function buatUser(string $level = 'Pengguna'): User
{
    return User::create([
        'user_username' => strtolower($level),
        'user_password' => 'rahasia123',
        'user_fullname' => 'User '.$level,
        'user_email' => strtolower($level).'@tes.test',
        'user_nohp' => '081234567890',
        'user_alamat' => 'Malang',
        'user_level' => $level,
    ]);
}

it('menampilkan katalog untuk tamu', function () {
    buatPakaian();

    $this->get('/')->assertOk()->assertSee('Kemeja Tes');
});

it('mengarahkan tamu ke halaman login saat membuka area admin', function () {
    $this->get('/admin')->assertRedirect('/login');
});

it('melarang pengguna biasa membuka area admin', function () {
    $this->actingAs(buatUser('Pengguna'))->get('/admin')->assertForbidden();
});

it('mengizinkan admin membuka dashboard', function () {
    $this->actingAs(buatUser('Admin'))->get('/admin')->assertOk();
});

it('membuat pembelian dari keranjang dan mengurangi stok', function () {
    $pakaian = buatPakaian(5);
    $user = buatUser('Pengguna');
    $metode = $user->metodePembayaran()->create([
        'metode_pembayaran_jenis' => 'COD',
        'metode_pembayaran_nomor' => null,
    ]);

    $this->actingAs($user)
        ->withSession(['cart' => [$pakaian->pakaian_id => 2]])
        ->post(route('checkout.store'), ['metode_pembayaran_id' => $metode->metode_pembayaran_id])
        ->assertRedirect();

    expect($pakaian->fresh()->pakaian_stok)->toBe(3);
    $this->assertDatabaseHas('pembelian', ['pembelian_total_harga' => 100000]);
    $this->assertDatabaseHas('pembelian_detail', ['pembelian_detail_jumlah' => 2]);
});
