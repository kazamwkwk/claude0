<x-layout title="Kategori Pakaian">
    <h1 class="mb-4 text-2xl font-bold text-stone-900">Kategori Pakaian</h1>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card overflow-hidden lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="th">#</th>
                            <th class="th">Nama kategori</th>
                            <th class="th text-right">Jumlah pakaian</th>
                            <th class="th"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($kategori as $item)
                            <tr>
                                <td class="td">{{ $loop->iteration }}</td>
                                <td class="td font-medium text-stone-900">{{ $item->kategori_pakaian_nama }}</td>
                                <td class="td text-right">{{ $item->pakaian_count }}</td>
                                <td class="td">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('admin.kategori.destroy', $item) }}" data-confirm="Hapus kategori ini?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="td text-center text-stone-500">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.kategori.store') }}" class="card h-fit space-y-4 p-5">
            @csrf
            <h2 class="font-bold text-stone-900">Tambah kategori</h2>
            <div>
                <label class="label" for="nama">Nama kategori</label>
                <input id="nama" name="nama" value="{{ old('nama') }}" class="input">
                <x-error name="nama" />
            </div>
            <button class="btn btn-primary w-full">Simpan</button>
        </form>
    </div>
</x-layout>
