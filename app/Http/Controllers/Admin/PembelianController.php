<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PembelianController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = $request->query('q');

        $pembelian = Pembelian::with(['user', 'metodePembayaran'])
            ->withCount('detail')
            ->when($request->query('status'), fn ($query, $status) => $query->where('pembelian_status', $status))
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->where('user_fullname', 'like', '%'.$keyword.'%')
                        ->orWhere('user_username', 'like', '%'.$keyword.'%');
                });
            })
            ->orderByDesc('pembelian_id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.pembelian.index', ['pembelian' => $pembelian]);
    }

    public function show(Pembelian $pembelian): View
    {
        $pembelian->load(['user', 'metodePembayaran', 'detail.pakaian']);

        return view('pages.admin.pembelian.show', ['pembelian' => $pembelian]);
    }

    public function status(Request $request, Pembelian $pembelian): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in($pembelian->pilihanAdmin())]]);

        return $pembelian->ubahStatus([$pembelian->pembelian_status], $data['status'])
            ? back()->with('success', 'Status pesanan diperbarui.')
            : back()->with('error', 'Status pesanan sudah berubah, muat ulang halaman.');
    }
}
