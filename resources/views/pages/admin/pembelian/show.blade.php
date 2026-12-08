<x-layout :title="'Pembelian #'.$pembelian->pembelian_id">
    <a href="{{ route('admin.pembelian.index') }}" class="mb-4 inline-block text-sm text-stone-500 hover:text-stone-800">&larr; Data pembelian</a>
    <h1 class="mb-4 text-2xl font-bold text-stone-900">Pembelian #{{ $pembelian->pembelian_id }}</h1>

    <div class="card mb-4 grid gap-4 p-5 text-sm sm:grid-cols-3">
        <div>
            <p class="text-xs font-semibold uppercase text-stone-500">Pembeli</p>
            <p class="font-semibold text-stone-900">{{ $pembelian->user->user_fullname }}</p>
            <p>{{ $pembelian->user->user_nohp }} &middot; {{ $pembelian->user->user_email }}</p>
            <p class="text-stone-500">{{ $pembelian->user->user_alamat }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase text-stone-500">Tanggal</p>
            <p class="font-semibold text-stone-900">{{ $pembelian->pembelian_tanggal->format('d M Y H:i') }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase text-stone-500">Pembayaran</p>
            <p class="font-semibold text-stone-900">{{ $pembelian->metodePembayaran?->label ?? '-' }}</p>
        </div>
    </div>

    <x-pembelian-detail :pembelian="$pembelian" />
</x-layout>
