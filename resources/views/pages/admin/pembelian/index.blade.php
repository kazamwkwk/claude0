<x-layout title="Data Pembelian">
    <h1 class="mb-4 text-2xl font-bold text-stone-900">Data Pembelian</h1>

    <form method="GET" class="mb-4 flex gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / username pembeli..." class="input">
        <select name="status" class="input w-auto">
            <option value="">Semua status</option>
            @foreach (\App\Models\Pembelian::STATUS as $status)
                <option @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Cari</button>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="th">No.</th>
                        <th class="th">Pembeli</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Pembayaran</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Item</th>
                        <th class="th text-right">Total</th>
                        <th class="th"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($pembelian as $item)
                        <tr>
                            <td class="td font-semibold">#{{ $item->pembelian_id }}</td>
                            <td class="td">{{ $item->user->user_fullname }} <span class="text-stone-400">({{ $item->user->user_username }})</span></td>
                            <td class="td whitespace-nowrap">{{ $item->pembelian_tanggal->format('d M Y H:i') }}</td>
                            <td class="td">{{ $item->metodePembayaran?->metode_pembayaran_jenis }}</td>
                            <td class="td whitespace-nowrap">{{ $item->pembelian_status }}</td>
                            <td class="td text-right">{{ $item->detail_count }}</td>
                            <td class="td whitespace-nowrap text-right font-semibold">Rp {{ number_format($item->pembelian_total_harga, 0, ',', '.') }}</td>
                            <td class="td text-right"><a href="{{ route('admin.pembelian.show', $item) }}" class="btn btn-outline btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="td text-center text-stone-500">Belum ada data pembelian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $pembelian->links() }}</div>
</x-layout>
