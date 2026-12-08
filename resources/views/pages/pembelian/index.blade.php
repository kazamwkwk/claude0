<x-layout title="Riwayat Pembelian">
    <h1 class="mb-4 text-2xl font-bold text-stone-900">Riwayat Pembelian</h1>

    @if ($pembelian->isEmpty())
        <div class="card p-10 text-center text-stone-500">Kamu belum pernah melakukan pembelian.</div>
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="th">No. Pembelian</th>
                            <th class="th">Tanggal</th>
                            <th class="th">Pembayaran</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Item</th>
                            <th class="th text-right">Total</th>
                            <th class="th"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($pembelian as $item)
                            <tr>
                                <td class="td font-semibold">#{{ $item->pembelian_id }}</td>
                                <td class="td whitespace-nowrap">{{ $item->pembelian_tanggal->format('d M Y H:i') }}</td>
                                <td class="td">{{ $item->metodePembayaran?->metode_pembayaran_jenis }}</td>
                                <td class="td whitespace-nowrap">{{ $item->pembelian_status }}</td>
                                <td class="td text-right">{{ $item->detail_count }}</td>
                                <td class="td text-right font-semibold">Rp {{ number_format($item->pembelian_total_harga, 0, ',', '.') }}</td>
                                <td class="td text-right"><a href="{{ route('pembelian.show', $item) }}" class="btn btn-outline btn-sm">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $pembelian->links() }}</div>
    @endif
</x-layout>
