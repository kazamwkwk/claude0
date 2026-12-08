<x-layout title="Katalog">
    <h1 class="mb-1 text-2xl font-extrabold text-slate-900">Katalog Pakaian</h1>
    <p class="mb-5 text-sm text-slate-500">{{ $pakaian->total() }} pakaian di katalog</p>

    <div class="grid gap-6 lg:grid-cols-[16rem_1fr]">
    <form method="GET" action="{{ route('home') }}" class="card h-fit space-y-3 p-4">
        <h2 class="font-bold text-blue-700">Cari &amp; filter</h2>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pakaian..." class="input">
        <select name="kategori" class="input">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->kategori_pakaian_id }}" @selected(request('kategori') == $item->kategori_pakaian_id)>{{ $item->kategori_pakaian_nama }}</option>
            @endforeach
        </select>
        <select name="ukuran" class="input">
            <option value="">Semua ukuran</option>
            @foreach (\App\Models\UkuranPakaian::all() as $item)
                <option value="{{ $item->ukuran_pakaian_id }}" @selected(request('ukuran') == $item->ukuran_pakaian_id)>{{ $item->ukuran_pakaian_nama }}</option>
            @endforeach
        </select>
        <select name="kondisi" class="input">
            <option value="">Semua kondisi</option>
            @foreach (\App\Models\KondisiBarang::all() as $item)
                <option value="{{ $item->kondisi_barang_id }}" @selected(request('kondisi') == $item->kondisi_barang_id)>{{ $item->kondisi_barang_nama }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary w-full">Terapkan</button>
        <a href="{{ route('home') }}" class="btn btn-outline w-full">Reset</a>
    </form>

    <div class="min-w-0">
    @if ($pakaian->isEmpty())
        <div class="card p-10 text-center text-slate-500">Belum ada pakaian yang cocok dengan pencarianmu.</div>
    @else
        <div class="grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-3">
            @foreach ($pakaian as $item)
                <x-pakaian-card :pakaian="$item" />
            @endforeach
        </div>
        <div class="mt-6">{{ $pakaian->links() }}</div>
    @endif
    </div>
    </div>
</x-layout>
