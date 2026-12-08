<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembelianController extends Controller
{
    public function index(Request $request): View
    {
        $pembelian = Pembelian::with('metodePembayaran')
            ->withCount('detail')
            ->where('pembelian_user_id', $request->user()->user_id)
            ->orderByDesc('pembelian_id')
            ->paginate(10);

        return view('pages.pembelian.index', ['pembelian' => $pembelian]);
    }

    public function show(Request $request, Pembelian $pembelian): View
    {
        abort_unless((int) $pembelian->pembelian_user_id === (int) $request->user()->user_id, 404);

        $pembelian->load(['detail.pakaian', 'metodePembayaran']);

        return view('pages.pembelian.show', ['pembelian' => $pembelian]);
    }

    public function batal(Request $request, Pembelian $pembelian): RedirectResponse
    {
        abort_unless((int) $pembelian->pembelian_user_id === (int) $request->user()->user_id, 404);

        return $pembelian->ubahStatus([Pembelian::MENUNGGU], Pembelian::BATAL)
            ? back()->with('success', 'Pesanan dibatalkan.')
            : back()->with('error', 'Pesanan sudah tidak bisa dibatalkan.');
    }

    public function terima(Request $request, Pembelian $pembelian): RedirectResponse
    {
        abort_unless((int) $pembelian->pembelian_user_id === (int) $request->user()->user_id, 404);

        return $pembelian->ubahStatus([Pembelian::DIKIRIM], Pembelian::SELESAI)
            ? back()->with('success', 'Pesanan selesai. Terima kasih!')
            : back()->with('error', 'Pesanan belum dikirim.');
    }
}
