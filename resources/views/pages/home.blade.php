<x-layout title="Katalog">
    {{-- Banner terang --}}
    <section class="relative mb-8 overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-100 via-white to-violet-200 px-6 py-8 sm:px-10 sm:py-12">
        <div class="absolute -right-10 -top-10 h-56 w-56 rounded-full bg-violet-300/40 blur-3xl"></div>
        <div class="absolute -bottom-16 left-1/3 h-52 w-52 rounded-full bg-blue-300/40 blur-3xl"></div>
        <div class="relative max-w-xl">
            <span class="chip bg-white/80 text-violet-700 ring-violet-200">Kota Malang</span>
            <h1 class="mt-3 text-3xl font-black leading-tight text-slate-900 sm:text-4xl">Temukan pakaian thrift <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">yang kamu suka</span></h1>
            <p class="mt-2 text-sm text-slate-600">{{ $pakaian->total() }} pakaian siap dipilih. Cari, saring, lalu masukkan ke keranjang.</p>
            <form method="GET" action="{{ route('home') }}" class="mt-5 flex gap-2 md:hidden">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pakaian..." class="input rounded-full">
                <button class="btn btn-primary">Cari</button>
            </form>
        </div>
    </section>

    {{-- Chip kategori --}}
    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('home', request()->except('kategori', 'page')) }}" class="chip whitespace-nowrap {{ request('kategori') ? 'bg-white text-slate-600 ring-blue-100 hover:bg-blue-50' : 'bg-violet-600 text-white ring-violet-600' }}">Semua</a>
        @foreach ($kategori as $item)
            @php $aktif = request('kategori') == $item->kategori_pakaian_id; @endphp
            <a href="{{ route('home', array_merge(request()->except('page'), ['kategori' => $item->kategori_pakaian_id])) }}" class="chip whitespace-nowrap {{ $aktif ? 'bg-violet-600 text-white ring-violet-600' : 'bg-white text-slate-600 ring-blue-100 hover:bg-blue-50' }}">{{ $item->kategori_pakaian_nama }}</a>
        @endforeach
    </div>

    {{-- Filter horizontal --}}
    <form method="GET" action="{{ route('home') }}" class="card mb-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_auto_auto]">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Kata kunci..." class="input">
        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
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
        <button class="btn btn-primary">Terapkan</button>
        <a href="{{ route('home') }}" class="btn btn-outline">Reset</a>
    </form>

    @if ($pakaian->isEmpty())
        <div class="card p-10 text-center text-slate-500">Belum ada pakaian yang cocok dengan pencarianmu.</div>
    @else
        <div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 xl:grid-cols-4">
            @foreach ($pakaian as $item)
                <x-pakaian-card :pakaian="$item" />
            @endforeach
        </div>
        <div class="mt-8">{{ $pakaian->links() }}</div>
    @endif
</x-layout>
