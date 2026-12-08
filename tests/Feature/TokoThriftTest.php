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
    $this->get('/admin')->assertRedirect('/admin/login');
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

it('menjalankan alur konfirmasi manual sampai selesai dan masuk laporan', function () {
    $pakaian = buatPakaian(5);
    $user = buatUser('Pengguna');
    $admin = buatUser('Admin');
    $metode = $user->metodePembayaran()->create(['metode_pembayaran_jenis' => 'COD']);

    $this->actingAs($user)->post(route('cart.add', $pakaian), ['jumlah' => 2]);
    $this->post(route('checkout.store'), ['metode_pembayaran_id' => $metode->getKey()]);
    $pesanan = $user->pembelian()->first();
    expect($pesanan->pembelian_status)->toBe('Menunggu Konfirmasi');
    $this->get(route('pembelian.show', $pesanan))->assertOk();
    $this->get(route('pembelian.index'))->assertOk();

    $this->actingAs($admin)->patch(route('admin.pembelian.status', $pesanan), ['status' => 'Diproses']);
    $this->patch(route('admin.pembelian.status', $pesanan), ['status' => 'Dikirim']);
    $this->actingAs($user)->patch(route('pembelian.terima', $pesanan));
    expect($pesanan->fresh()->pembelian_status)->toBe('Selesai');

    $this->actingAs($admin)->get(route('admin.laporan.index'))->assertOk()->assertSee('100.000');
    expect($this->get(route('admin.laporan.export'))->streamedContent())->toContain('Selesai');
    foreach (['admin.dashboard', 'admin.pembelian.index', 'admin.ukuran.index', 'admin.kondisi.index', 'admin.pakaian.create'] as $rute) {
        $this->get(route($rute))->assertOk();
    }
    $this->get(route('admin.pembelian.show', $pesanan))->assertOk();
});

it('mengembalikan stok sekali saja saat pesanan dibatalkan', function () {
    $pakaian = buatPakaian(5);
    $user = buatUser('Pengguna');
    $metode = $user->metodePembayaran()->create(['metode_pembayaran_jenis' => 'COD']);

    $this->actingAs($user)->post(route('cart.add', $pakaian), ['jumlah' => 2]);
    $this->post(route('checkout.store'), ['metode_pembayaran_id' => $metode->getKey()]);
    $pesanan = $user->pembelian()->first();
    $this->patch(route('pembelian.batal', $pesanan));
    $this->patch(route('pembelian.batal', $pesanan));

    expect($pakaian->fresh()->pakaian_stok)->toBe(5);
});

it('memisahkan login admin dan pembeli', function () {
    buatUser('Admin');
    $data = ['username' => 'admin', 'password' => 'rahasia123'];

    $this->post('/login', $data);
    $this->assertGuest();
    $this->post('/admin/login', $data)->assertRedirect('/admin');
    $this->assertAuthenticated();
});
