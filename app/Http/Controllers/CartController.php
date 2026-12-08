<?php

namespace App\Http\Controllers;

use App\Models\Pakaian;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('pages.cart', [
            'items' => Cart::items(),
            'total' => Cart::total(),
        ]);
    }

    public function add(Request $request, Pakaian $pakaian): RedirectResponse
    {
        $request->validate([
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $jumlah = (int) $request->input('jumlah', 1);

        if ($pakaian->pakaian_stok < 1) {
            return back()->with('error', 'Stok "'.$pakaian->pakaian_nama.'" sedang habis.');
        }

        if (Cart::quantity($pakaian->pakaian_id) + $jumlah > $pakaian->pakaian_stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia ('.$pakaian->pakaian_stok.').');
        }

        Cart::add($pakaian->pakaian_id, $jumlah);

        return back()->with('success', '"'.$pakaian->pakaian_nama.'" ditambahkan ke keranjang.');
    }

    public function update(Request $request, Pakaian $pakaian): RedirectResponse
    {
        $request->validate([
            'jumlah' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $jumlah = (int) $request->input('jumlah');

        if ($jumlah > $pakaian->pakaian_stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia ('.$pakaian->pakaian_stok.').');
        }

        Cart::set($pakaian->pakaian_id, $jumlah);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Pakaian $pakaian): RedirectResponse
    {
        Cart::remove($pakaian->pakaian_id);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
