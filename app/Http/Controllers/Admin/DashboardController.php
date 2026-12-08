<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pakaian;
use App\Models\Pembelian;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.dashboard', [
            'jumlahPakaian' => Pakaian::count(),
            'jumlahPengguna' => User::where('user_level', 'Pengguna')->count(),
            'jumlahPembelian' => Pembelian::count(),
            'totalPendapatan' => (int) Pembelian::pendapatan()->sum('pembelian_total_harga'),
            'pembelianTerbaru' => Pembelian::with('user')
                ->orderByDesc('pembelian_id')
                ->limit(5)
                ->get(),
            'stokMenipis' => Pakaian::with('kategori')
                ->where('pakaian_stok', '<=', 3)
                ->orderBy('pakaian_stok')
                ->limit(5)
                ->get(),
        ]);
    }
}
