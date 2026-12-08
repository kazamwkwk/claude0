<x-layout :title="'Pembelian #'.$pembelian->pembelian_id">
    <a href="{{ route('pembelian.index') }}" class="mb-4 inline-block text-sm text-stone-500 hover:text-stone-800">&larr; Riwayat pembelian</a>
    <h1 class="mb-1 text-2xl font-bold text-stone-900">Pembelian #{{ $pembelian->pembelian_id }}</h1>
    <p class="mb-4 text-sm text-stone-500">
        {{ $pembelian->pembelian_tanggal->format('d M Y H:i') }} &middot;
        {{ $pembelian->metodePembayaran?->label ?? '-' }}
    </p>
    <x-pembelian-detail :pembelian="$pembelian" />
</x-layout>
