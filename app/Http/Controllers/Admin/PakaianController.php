<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PakaianRequest;
use App\Models\KategoriPakaian;
use App\Models\Pakaian;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PakaianController extends Controller
{
    public function index(Request $request): View
    {
        $pakaian = Pakaian::with('kategori')
            ->cari($request->query('q'))
            ->filterKategori($request->query('kategori'))
            ->orderByDesc('pakaian_id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.pakaian.index', [
            'pakaian' => $pakaian,
            'kategori' => KategoriPakaian::orderBy('kategori_pakaian_nama')->get(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.pakaian.form', [
            'pakaian' => new Pakaian,
            'kategori' => KategoriPakaian::orderBy('kategori_pakaian_nama')->get(),
        ]);
    }

    public function store(PakaianRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Pakaian::create([
            'pakaian_kategori_pakaian_id' => $data['kategori_id'],
            'pakaian_nama' => $data['nama'],
            'pakaian_harga' => $data['harga'],
            'pakaian_stok' => $data['stok'],
            'pakaian_ukuran_pakaian_id' => $data['ukuran_id'] ?? null,
            'pakaian_kondisi_barang_id' => $data['kondisi_id'] ?? null,
            'pakaian_gambar_url' => $request->hasFile('gambar')
                ? Media::store($request->file('gambar'), 'pakaian')
                : 'images/placeholder-pakaian.svg',
        ]);

        return redirect()->route('admin.pakaian.index')->with('success', 'Pakaian berhasil ditambahkan.');
    }

    public function edit(Pakaian $pakaian): View
    {
        return view('pages.admin.pakaian.form', [
            'pakaian' => $pakaian,
            'kategori' => KategoriPakaian::orderBy('kategori_pakaian_nama')->get(),
        ]);
    }

    public function update(PakaianRequest $request, Pakaian $pakaian): RedirectResponse
    {
        $data = $request->validated();

        $values = [
            'pakaian_kategori_pakaian_id' => $data['kategori_id'],
            'pakaian_nama' => $data['nama'],
            'pakaian_harga' => $data['harga'],
            'pakaian_stok' => $data['stok'],
            'pakaian_ukuran_pakaian_id' => $data['ukuran_id'] ?? null,
            'pakaian_kondisi_barang_id' => $data['kondisi_id'] ?? null,
        ];

        if ($request->hasFile('gambar')) {
            Media::delete($pakaian->pakaian_gambar_url);
            $values['pakaian_gambar_url'] = Media::store($request->file('gambar'), 'pakaian');
        }

        $pakaian->update($values);

        return redirect()->route('admin.pakaian.index')->with('success', 'Pakaian berhasil diperbarui.');
    }

    public function destroy(Pakaian $pakaian): RedirectResponse
    {
        if ($pakaian->detail()->exists()) {
            return back()->with('error', 'Pakaian sudah ada di riwayat pembelian sehingga tidak bisa dihapus. Ubah stok menjadi 0 jika sudah tidak dijual.');
        }

        Media::delete($pakaian->pakaian_gambar_url);
        $pakaian->delete();

        return redirect()->route('admin.pakaian.index')->with('success', 'Pakaian berhasil dihapus.');
    }
}
