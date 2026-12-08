<x-layout title="Edit Metode Pembayaran">
    <div class="mx-auto max-w-md">
        <form method="POST" action="{{ route('metode-pembayaran.update', $metode) }}" class="card space-y-4 p-6">
            @csrf @method('PUT')
            <h1 class="text-xl font-bold text-stone-900">Edit metode pembayaran</h1>
            <div>
                <label class="label" for="jenis">Jenis</label>
                <select id="jenis" name="jenis" class="input">
                    @foreach ($jenis as $item)
                        <option value="{{ $item }}" @selected(old('jenis', $metode->metode_pembayaran_jenis) === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                <x-error name="jenis" />
            </div>
            <div>
                <label class="label" for="nomor">Nomor</label>
                <input id="nomor" name="nomor" value="{{ old('nomor', $metode->metode_pembayaran_nomor) }}" class="input" placeholder="Kosongkan untuk COD">
                <x-error name="nomor" />
            </div>
            <div class="flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('metode-pembayaran.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-layout>
