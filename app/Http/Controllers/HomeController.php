<?php

namespace App\Http\Controllers;

use App\Models\KategoriPakaian;
use App\Models\Pakaian;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $pakaian = Pakaian::with(['kategori', 'ukuran', 'kondisi'])
            ->when($request->query('ukuran'), fn ($q, $id) => $q->where('pakaian_ukuran_pakaian_id', $id))
            ->when($request->query('kondisi'), fn ($q, $id) => $q->where('pakaian_kondisi_barang_id', $id))
            ->cari($request->query('q'))
            ->filterKategori($request->query('kategori'))
            ->orderByDesc('pakaian_id')
            ->paginate(12)
            ->withQueryString();

        return view('pages.home', [
            'pakaian' => $pakaian,
            'kategori' => KategoriPakaian::orderBy('kategori_pakaian_nama')->get(),
        ]);
    }

    public function show(Pakaian $pakaian): View
    {
        $pakaian->load('kategori');

        $terkait = Pakaian::where('pakaian_kategori_pakaian_id', $pakaian->pakaian_kategori_pakaian_id)
            ->where('pakaian_id', '!=', $pakaian->pakaian_id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('pages.pakaian-detail', [
            'pakaian' => $pakaian,
            'terkait' => $terkait,
        ]);
    }
}
