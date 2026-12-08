<x-layout title="Katalog">
    <section class="mb-6 overflow-hidden rounded-2xl bg-gradient-to-r from-stone-900 to-stone-700 px-6 py-8 text-white sm:px-10 sm:py-12">
        <p class="text-sm font-semibold uppercase tracking-widest text-amber-400">Thrift Shop Malang</p>
        <h1 class="mt-2 max-w-xl text-2xl font-bold sm:text-4xl">Pakaian preloved berkualitas, harga bersahabat.</h1>
        <p class="mt-2 max-w-xl text-sm text-stone-300 sm:text-base">Temukan baju, celana, jaket, dan pakaian lainnya yang masih layak dan penuh gaya.</p>
    </section>

    <form method="GET" action="{{ route('home') }}" class="mb-6 flex flex-col gap-3 sm:flex-row">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pakaian..." class="input sm:flex-1">
        <select name="kategori" class="input sm:w-56">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->kategori_pakaian_id }}" @selected(request('kategori') == $item->kategori_pakaian_id)>{{ $item->kategori_pakaian_nama }}</option>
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
