<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Pakaian;
use App\Models\Pembelian;
use App\Models\PembelianDetail;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('pages.checkout', [
            'items' => $items,
            'total' => Cart::total(),
            'metode' => $request->user()->metodePembayaran()->get(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        try {
            $pembelian = DB::transaction(function () use ($request, $items) {
                $baris = [];
                $total = 0;

                // Kunci baris pakaian agar stok tidak bentrok dengan pembeli lain
                foreach ($items as $item) {
                    $pakaian = Pakaian::lockForUpdate()->find($item['pakaian']->pakaian_id);

                    if (! $pakaian || $pakaian->pakaian_stok < $item['jumlah']) {
                        throw new \RuntimeException('Stok "'.$item['pakaian']->pakaian_nama.'" tidak mencukupi.');
                    }

                    $subtotal = $pakaian->pakaian_harga * $item['jumlah'];
                    $total += $subtotal;
                    $baris[] = [$pakaian, $item['jumlah'], $subtotal];
                }

                $pembelian = Pembelian::create([
                    'pembelian_user_id' => $request->user()->user_id,
                    'pembelian_metode_pembayaran_id' => $request->validated('metode_pembayaran_id'),
                    'pembelian_tanggal' => now(),
                    'pembelian_total_harga' => $total,
                ]);

                foreach ($baris as [$pakaian, $jumlah, $subtotal]) {
                    PembelianDetail::create([
                        'pembelian_detail_pembelian_id' => $pembelian->pembelian_id,
                        'pembelian_detail_pakaian_id' => $pakaian->pakaian_id,
                        'pembelian_detail_jumlah' => $jumlah,
                        'pembelian_detail_total_harga' => $subtotal,
                    ]);

                    $pakaian->decrement('pakaian_stok', $jumlah);
                }

                return $pembelian;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        Cart::clear();

        return redirect()
            ->route('pembelian.show', $pembelian)
            ->with('success', 'Pembelian berhasil dibuat. Terima kasih sudah berbelanja!');
    }
}
