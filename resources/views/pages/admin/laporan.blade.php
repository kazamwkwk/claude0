<x-layout title="Laporan Penjualan">
    <h1 class="mb-4 text-2xl font-bold text-stone-900">Laporan Penjualan</h1>

    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <label class="label">Dari <input type="date" name="dari" value="{{ request('dari') }}" class="input"></label>
        <label class="label">Sampai <input type="date" name="sampai" value="{{ request('sampai') }}" class="input"></label>
        <button class="btn btn-dark">Tampilkan</button>
        <a href="{{ route('admin.laporan.export', request()->only('dari', 'sampai')) }}" class="btn btn-primary">Unduh CSV</a>
    </form>

    <p class="mb-3 text-sm text-stone-600">{{ $pembelian->count() }} transaksi &middot; {{ $terjual }} item &middot; <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></p>

    <div class="card overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200">
            <thead class="bg-stone-50"><tr><th class="th">No.</th><th class="th">Tanggal</th><th class="th">Pembeli</th><th class="th">Status</th><th class="th text-right">Total</th></tr></thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($pembelian as $item)
                    <tr>
                        <td class="td">#{{ $item->pembelian_id }}</td>
                        <td class="td whitespace-nowrap">{{ $item->pembelian_tanggal->format('d M Y H:i') }}</td>
                        <td class="td">{{ $item->user->user_fullname }}</td>
                        <td class="td">{{ $item->pembelian_status }}</td>
                        <td class="td text-right font-semibold">Rp {{ number_format($item->pembelian_total_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="td text-center text-stone-500">Belum ada penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
