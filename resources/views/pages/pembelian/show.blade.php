<x-layout :title="'Pembelian #'.$pembelian->pembelian_id">
    <a href="{{ route('pembelian.index') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-800">&larr; Riwayat pembelian</a>
    <h1 class="mb-1 text-2xl font-bold text-slate-900">Pembelian #{{ $pembelian->pembelian_id }}</h1>
    <p class="mb-4 text-sm text-slate-500">
        {{ $pembelian->pembelian_tanggal->format('d M Y H:i') }} &middot;
        {{ $pembelian->metodePembayaran?->label ?? '-' }}
    </p>
    <div class="card mb-4 flex flex-wrap items-center justify-between gap-3 p-4">
        <p class="text-sm">Status: <strong>{{ $pembelian->pembelian_status }}</strong></p>
        @if ($pembelian->pembelian_status === \App\Models\Pembelian::MENUNGGU)
            <form method="POST" action="{{ route('pembelian.batal', $pembelian) }}" data-confirm="Batalkan pesanan ini?">
                @csrf @method('PATCH')
                <button class="btn btn-danger btn-sm">Batalkan pesanan</button>
            </form>
        @elseif ($pembelian->pembelian_status === \App\Models\Pembelian::DIKIRIM)
            <form method="POST" action="{{ route('pembelian.terima', $pembelian) }}">
                @csrf @method('PATCH')
                <button class="btn btn-primary btn-sm">Pesanan diterima</button>
            </form>
        @endif
    </div>
    <x-pembelian-detail :pembelian="$pembelian" />
</x-layout>
