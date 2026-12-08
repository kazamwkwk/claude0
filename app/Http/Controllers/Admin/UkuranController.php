<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UkuranPakaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UkuranController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.master', [
            'judul' => 'Ukuran',
            'slug' => 'ukuran',
            'tabel' => 'ukuran_pakaian',
            'daftar' => UkuranPakaian::withCount('pakaian')->orderBy('ukuran_pakaian_id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['nama' => ['required', 'string', 'max:50', 'unique:ukuran_pakaian,ukuran_pakaian_nama']]);
        UkuranPakaian::create(['ukuran_pakaian_nama' => $data['nama']]);

        return back()->with('success', 'Ukuran berhasil ditambahkan.');
    }

    public function update(Request $request, UkuranPakaian $ukuran): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('ukuran_pakaian', 'ukuran_pakaian_nama')->ignore($ukuran->getKey(), 'ukuran_pakaian_id')],
        ]);
        $ukuran->update(['ukuran_pakaian_nama' => $data['nama']]);

        return back()->with('success', 'Ukuran berhasil diperbarui.');
    }

    public function destroy(UkuranPakaian $ukuran): RedirectResponse
    {
        if ($ukuran->pakaian()->exists()) {
            return back()->with('error', 'Ukuran masih dipakai oleh data pakaian.');
        }

        $ukuran->delete();

        return back()->with('success', 'Ukuran berhasil dihapus.');
    }
}
