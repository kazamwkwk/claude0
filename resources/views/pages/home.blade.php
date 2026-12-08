<x-layout title="Katalog">
    <section class="mb-8 rounded-3xl bg-stone-900 px-6 py-12 text-white sm:px-12 sm:py-20">
        <p class="inline-block rounded-full bg-amber-500/20 px-3 py-1 text-xs font-bold uppercase text-amber-400">Drop terbaru minggu ini</p>
        <h1 class="mt-5 max-w-2xl text-3xl font-extrabold leading-tight sm:text-5xl">Pakaian Vintage Pilihan, <span class="text-amber-500">Gaya Otentik</span> Kota Malang</h1>
        <p class="mt-4 max-w-xl text-sm text-stone-300 sm:text-base">Temukan koleksi thrift pilihan untuk melengkapi gaya sehari-hari dengan harga bersahabat.</p>
        <a href="#katalog" class="btn btn-primary mt-8">Jelajahi semua produk &rarr;</a>
    </section>

    <form id="katalog" method="GET" action="{{ route('home') }}" class="scroll-mt-24 mb-6 flex flex-col gap-3 sm:flex-row">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pakaian..." class="input sm:flex-1">
        <select name="kategori" class="input sm:w-56">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->kategori_pakaian_id }}" @selected(request('kategori') == $item->kategori_pakaian_id)>{{ $item->kategori_pakaian_nama }}</option>
            @endforeach
        </select>
        <select name="ukuran" class="input sm:w-40">
            <option value="">Semua ukuran</option>
            @foreach (\App\Models\UkuranPakaian::all() as $item)
                <option value="{{ $item->ukuran_pakaian_id }}" @selected(request('ukuran') == $item->ukuran_pakaian_id)>{{ $item->ukuran_pakaian_nama }}</option>
            @endforeach
        </select>
        <select name="kondisi" class="input sm:w-44">
            <option value="">Semua kondisi</option>
            @foreach (\App\Models\KondisiBarang::all() as $item)
                <option value="{{ $item->kondisi_barang_id }}" @selected(request('kondisi') == $item->kondisi_barang_id)>{{ $item->kondisi_barang_nama }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Cari</button>
    </form>

    @if ($pakaian->isEmpty())
        <div class="card p-10 text-center text-stone-500">Belum ada pakaian yang cocok dengan pencarianmu.</div>
    @else
        <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($pakaian as $item)
                <x-pakaian-card :pakaian="$item" />
            @endforeach
        </div>
        <div class="mt-6">{{ $pakaian->links() }}</div>
    @endif
</x-layout>
