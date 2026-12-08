<x-layout :title="$judul">
    <h1 class="mb-4 text-2xl font-bold text-slate-900">{{ $judul }}</h1>

    <form method="POST" action="{{ route('admin.'.$slug.'.store') }}" class="card mb-4 flex flex-wrap gap-2 p-4">
        @csrf
        <input name="nama" class="input min-w-0 flex-1" placeholder="Tambah {{ strtolower($judul) }} baru" required maxlength="50">
        <button class="btn btn-primary">Simpan</button>
        <div class="w-full"><x-error name="nama" /></div>
    </form>

    <div class="card divide-y divide-slate-100">
        @forelse ($daftar as $item)
            <div class="flex flex-wrap items-center gap-2 p-3">
                <form method="POST" action="{{ route('admin.'.$slug.'.update', $item) }}" class="flex min-w-0 flex-1 gap-2">
                    @csrf @method('PUT')
                    <input name="nama" value="{{ $item->{$tabel.'_nama'} }}" class="input" required maxlength="50">
                    <button class="btn btn-outline btn-sm">Ubah</button>
                </form>
                <span class="text-xs text-slate-500">{{ $item->pakaian_count }} pakaian</span>
                <form method="POST" action="{{ route('admin.'.$slug.'.destroy', $item) }}" data-confirm="Hapus data ini?">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        @empty
            <p class="p-4 text-center text-sm text-slate-500">Belum ada data.</p>
        @endforelse
    </div>
</x-layout>
