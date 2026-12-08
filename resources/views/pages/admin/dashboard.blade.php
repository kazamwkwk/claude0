<x-layout title="Dashboard Admin">
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Dashboard</h1>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ([
            ['Total pakaian', $jumlahPakaian, route('admin.pakaian.index')],
            ['Pengguna', $jumlahPengguna, route('admin.pengguna.index')],
            ['Pembelian', $jumlahPembelian, route('admin.pembelian.index')],
            ['Pendapatan', 'Rp '.number_format($totalPendapatan, 0, ',', '.'), route('admin.pembelian.index')],
        ] as [$label, $nilai, $url])
            <a href="{{ $url }}" class="card p-4 transition hover:border-violet-400 sm:p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-xl font-bold text-slate-900 sm:text-2xl">{{ $nilai }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="border-b border-slate-200 px-4 py-3 font-bold text-slate-900">Pembelian terbaru</div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pembelianTerbaru as $item)
                            <tr>
                                <td class="td font-semibold"><a class="hover:text-violet-700" href="{{ route('admin.pembelian.show', $item) }}">#{{ $item->pembelian_id }}</a></td>
                                <td class="td">{{ $item->user->user_fullname }}</td>
                                <td class="td whitespace-nowrap text-slate-500">{{ $item->pembelian_tanggal->format('d M Y') }}</td>
                                <td class="td text-right font-semibold">Rp {{ number_format($item->pembelian_total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td class="td text-center text-slate-500">Belum ada pembelian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="border-b border-slate-200 px-4 py-3 font-bold text-slate-900">Stok menipis (&le; 3)</div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($stokMenipis as $item)
                            <tr>
                                <td class="td font-medium"><a class="hover:text-violet-700" href="{{ route('admin.pakaian.edit', $item) }}">{{ $item->pakaian_nama }}</a></td>
                                <td class="td text-slate-500">{{ $item->kategori?->kategori_pakaian_nama }}</td>
                                <td class="td text-right font-semibold {{ $item->pakaian_stok < 1 ? 'text-red-600' : 'text-violet-700' }}">{{ $item->pakaian_stok }}</td>
                            </tr>
                        @empty
                            <tr><td class="td text-center text-slate-500">Semua stok aman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
