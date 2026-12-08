<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KondisiBarang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KondisiController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.master', [
            'judul' => 'Kondisi Barang',
            'slug' => 'kondisi',
            'tabel' => 'kondisi_barang',
            'daftar' => KondisiBarang::withCount('pakaian')->orderBy('kondisi_barang_id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['nama' => ['required', 'string', 'max:50', 'unique:kondisi_barang,kondisi_barang_nama']]);
        KondisiBarang::create(['kondisi_barang_nama' => $data['nama']]);

        return back()->with('success', 'Kondisi Barang berhasil ditambahkan.');
    }

    public function update(Request $request, KondisiBarang $kondisi): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('kondisi_barang', 'kondisi_barang_nama')->ignore($kondisi->getKey(), 'kondisi_barang_id')],
        ]);
        $kondisi->update(['kondisi_barang_nama' => $data['nama']]);

        return back()->with('success', 'Kondisi Barang berhasil diperbarui.');
    }

    public function destroy(KondisiBarang $kondisi): RedirectResponse
    {
        if ($kondisi->pakaian()->exists()) {
            return back()->with('error', 'Kondisi Barang masih dipakai oleh data pakaian.');
        }

        $kondisi->delete();

        return back()->with('success', 'Kondisi Barang berhasil dihapus.');
    }
}
