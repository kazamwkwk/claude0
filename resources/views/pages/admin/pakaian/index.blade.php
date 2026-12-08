<x-layout title="Data Pakaian">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-stone-900">Data Pakaian</h1>
        <a href="{{ route('admin.pakaian.create') }}" class="btn btn-primary">+ Tambah pakaian</a>
    </div>

    <form method="GET" class="mb-4 flex flex-col gap-3 sm:flex-row">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama pakaian..." class="input sm:flex-1">
        <select name="kategori" class="input sm:w-56">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->kategori_pakaian_id }}" @selected(request('kategori') == $item->kategori_pakaian_id)>{{ $item->kategori_pakaian_nama }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Filter</button>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="th">Pakaian</th>
                        <th class="th">Kategori</th>
                        <th class="th text-right">Harga</th>
                        <th class="th text-right">Stok</th>
                        <th class="th"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($pakaian as $item)
                        <tr>
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->gambar_src }}" alt="" class="h-12 w-12 rounded-lg object-cover">
                                    <span class="font-medium text-stone-900">{{ $item->pakaian_nama }}</span>
                                </div>
                            </td>
                            <td class="td">{{ $item->kategori?->kategori_pakaian_nama }}</td>
                            <td class="td whitespace-nowrap text-right">Rp {{ number_format($item->pakaian_harga, 0, ',', '.') }}</td>
                            <td class="td text-right {{ $item->pakaian_stok < 1 ? 'font-semibold text-red-600' : '' }}">{{ $item->pakaian_stok }}</td>
                            <td class="td">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.pakaian.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.pakaian.destroy', $item) }}" data-confirm="Hapus pakaian ini?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td text-center text-stone-500">Data pakaian tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $pakaian->links() }}</div>
</x-layout>
