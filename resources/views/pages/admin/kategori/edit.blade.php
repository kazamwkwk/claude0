<x-layout title="Edit Kategori">
    <div class="mx-auto max-w-md">
        <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="card space-y-4 p-6">
            @csrf @method('PUT')
            <h1 class="text-xl font-bold text-slate-900">Edit kategori</h1>
            <div>
                <label class="label" for="nama">Nama kategori</label>
                <input id="nama" name="nama" value="{{ old('nama', $kategori->kategori_pakaian_nama) }}" class="input">
                <x-error name="nama" />
            </div>
            <div class="flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-layout>
