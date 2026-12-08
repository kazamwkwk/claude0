<x-layout :title="$pakaian->pakaian_nama">
    <a href="{{ route('home') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-800">&larr; Kembali ke katalog</a>

    <div class="card grid gap-6 p-4 sm:p-6 md:grid-cols-2">
        <img src="{{ $pakaian->gambar_src }}" alt="{{ $pakaian->pakaian_nama }}" class="aspect-square w-full rounded-xl bg-slate-100 object-cover">
        <div class="flex flex-col">
            <span class="text-xs font-semibold uppercase tracking-wide text-violet-700">{{ $pakaian->kategori?->kategori_pakaian_nama }}</span>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $pakaian->pakaian_nama }}</h1>
            <p class="mt-3 text-3xl font-bold text-slate-900">Rp {{ number_format($pakaian->pakaian_harga, 0, ',', '.') }}</p>
            <p class="mt-2 text-sm text-slate-600">{{ collect([$pakaian->ukuran?->ukuran_pakaian_nama, $pakaian->kondisi?->kondisi_barang_nama])->filter()->implode(' · ') }}</p>
            <p class="mt-2 text-sm {{ $pakaian->pakaian_stok > 0 ? 'text-green-700' : 'text-red-600' }}">
                {{ $pakaian->pakaian_stok > 0 ? 'Stok tersedia: '.$pakaian->pakaian_stok : 'Stok habis' }}
            </p>

            <div class="mt-6">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk untuk membeli</a>
                @else
                    @unless (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('cart.add', $pakaian) }}" class="flex items-end gap-3">
                            @csrf
                            <div class="w-24">
                                <label class="label" for="jumlah">Jumlah</label>
                                <input id="jumlah" type="number" name="jumlah" value="1" min="1" max="{{ max($pakaian->pakaian_stok, 1) }}" class="input">
                            </div>
                            <button class="btn btn-primary" @disabled($pakaian->pakaian_stok < 1)>Tambah ke keranjang</button>
                        </form>
                        <x-error name="jumlah" />
                    @else
                        <a href="{{ route('admin.pakaian.edit', $pakaian) }}" class="btn btn-dark">Edit pakaian</a>
                    @endunless
                @endguest
            </div>
        </div>
    </div>

    @if ($terkait->isNotEmpty())
        <h2 class="mb-3 mt-8 text-lg font-bold text-slate-900">Pakaian serupa</h2>
        <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-4">
            @foreach ($terkait as $item)
                <x-pakaian-card :pakaian="$item" />
            @endforeach
        </div>
    @endif
</x-layout>
