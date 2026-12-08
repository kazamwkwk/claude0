@props(['pakaian'])
<div class="card flex flex-col overflow-hidden">
    <a href="{{ route('pakaian.show', $pakaian) }}" class="relative block aspect-square overflow-hidden bg-slate-100">
        <img src="{{ $pakaian->gambar_src }}" alt="{{ $pakaian->pakaian_nama }}" class="h-full w-full object-cover transition hover:scale-105" loading="lazy">
        @if ($pakaian->pakaian_stok < 1)
            <span class="absolute left-2 top-2 rounded bg-blue-700 px-2 py-0.5 text-xs font-semibold text-white">Habis</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-3 sm:p-4">
        <span class="text-xs font-medium uppercase tracking-wide text-violet-700">{{ $pakaian->kategori?->kategori_pakaian_nama }}</span>
        <a href="{{ route('pakaian.show', $pakaian) }}" class="mt-1 line-clamp-2 font-semibold text-slate-900 hover:text-violet-700">{{ $pakaian->pakaian_nama }}</a>
        <p class="mt-1 text-base font-bold text-slate-900">Rp {{ number_format($pakaian->pakaian_harga, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-500">{{ collect([$pakaian->ukuran?->ukuran_pakaian_nama, $pakaian->kondisi?->kondisi_barang_nama])->filter()->implode(' · ') }}</p>
        <p class="text-xs text-slate-500">Stok: {{ $pakaian->pakaian_stok }}</p>

        <div class="mt-3 flex-1"></div>
        @if (! auth()->check())
            <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk untuk membeli</a>
        @elseif (! auth()->user()->isAdmin())
            <form method="POST" action="{{ route('cart.add', $pakaian) }}">
                @csrf
                <button class="btn btn-primary btn-sm w-full" @disabled($pakaian->pakaian_stok < 1)>+ Keranjang</button>
            </form>
        @endif
    </div>
</div>
