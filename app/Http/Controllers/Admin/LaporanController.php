<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->query($request)->get();

        return view('pages.admin.laporan', [
            'pembelian' => $data,
            'total' => $data->sum('pembelian_total_harga'),
            'terjual' => $data->sum(fn ($p) => $p->detail->sum('pembelian_detail_jumlah')),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $data = $this->query($request)->get();

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Tanggal', 'Pembeli', 'Pembayaran', 'Status', 'Jumlah Item', 'Total (Rp)'], escape: '');

            foreach ($data as $p) {
                // cegah teks dibaca sebagai rumus saat dibuka di Excel
                $nama = preg_replace('/^[=+\-@\t\r]/', "'$0", $p->user->user_fullname);

                fputcsv($file, [
                    $p->pembelian_id,
                    $p->pembelian_tanggal->format('d/m/Y H:i'),
                    $nama,
                    $p->metodePembayaran?->metode_pembayaran_jenis,
                    $p->pembelian_status,
                    $p->detail->sum('pembelian_detail_jumlah'),
                    $p->pembelian_total_harga,
                ], escape: '');
            }

            fclose($file);
        }, 'laporan-penjualan-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function query(Request $request): Builder
    {
        $filter = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        return Pembelian::with(['user', 'metodePembayaran', 'detail'])
            ->pendapatan()
            ->when($filter['dari'] ?? null, fn ($q, $v) => $q->whereDate('pembelian_tanggal', '>=', $v))
            ->when($filter['sampai'] ?? null, fn ($q, $v) => $q->whereDate('pembelian_tanggal', '<=', $v))
            ->orderByDesc('pembelian_id');
    }
}
