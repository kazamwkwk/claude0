@props(['pakaian'])
<div class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-lg shadow-blue-900/5 ring-1 ring-blue-100/80 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10">
    <a href="{{ route('pakaian.show', $pakaian) }}" class="relative block aspect-[4/5] overflow-hidden bg-blue-50">
        <img src="{{ $pakaian->gambar_src }}" alt="{{ $pakaian->pakaian_nama }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
        <span class="absolute bottom-2 left-2 rounded-full bg-white/95 px-3 py-1 text-sm font-bold text-violet-700 shadow">Rp {{ number_format($pakaian->pakaian_harga, 0, ',', '.') }}</span>
        @if ($pakaian->pakaian_stok < 1)
            <span class="absolute right-2 top-2 rounded-full bg-slate-800/80 px-2.5 py-0.5 text-xs font-semibold text-white">Habis</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-3 sm:p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-blue-600">{{ $pakaian->kategori?->kategori_pakaian_nama }}</span>
        <a href="{{ route('pakaian.show', $pakaian) }}" class="mt-0.5 line-clamp-2 font-semibold text-slate-900 hover:text-violet-700">{{ $pakaian->pakaian_nama }}</a>
        <p class="mt-1 text-xs text-slate-500">{{ collect([$pakaian->ukuran?->ukuran_pakaian_nama, $pakaian->kondisi?->kondisi_barang_nama])->filter()->implode(' · ') }} &middot; Stok {{ $pakaian->pakaian_stok }}</p>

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
