<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KategoriRequest;
use App\Models\KategoriPakaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.kategori.index', [
            'kategori' => KategoriPakaian::withCount('pakaian')->orderBy('kategori_pakaian_id')->get(),
        ]);
    }

    public function store(KategoriRequest $request): RedirectResponse
    {
        KategoriPakaian::create([
            'kategori_pakaian_nama' => $request->validated('nama'),
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriPakaian $kategori): View
    {
        return view('pages.admin.kategori.edit', ['kategori' => $kategori]);
    }

    public function update(KategoriRequest $request, KategoriPakaian $kategori): RedirectResponse
    {
        $kategori->update([
            'kategori_pakaian_nama' => $request->validated('nama'),
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriPakaian $kategori): RedirectResponse
    {
        if ($kategori->pakaian()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh data pakaian sehingga tidak bisa dihapus.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
