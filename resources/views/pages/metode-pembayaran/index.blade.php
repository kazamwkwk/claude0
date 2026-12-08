<x-layout title="Metode Pembayaran">
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Metode Pembayaran</h1>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-3 lg:col-span-2">
            @forelse ($metode as $item)
                <div class="card flex items-center justify-between gap-3 p-4">
                    <div>
                        <p class="font-bold text-slate-900">{{ $item->metode_pembayaran_jenis }}</p>
                        <p class="text-sm text-slate-500">{{ $item->metode_pembayaran_jenis === 'COD' ? 'Bayar di tempat saat barang diterima' : $item->metode_pembayaran_nomor }}</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('metode-pembayaran.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('metode-pembayaran.destroy', $item) }}" data-confirm="Hapus metode pembayaran ini?">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="card p-8 text-center text-slate-500">Belum ada metode pembayaran. Tambahkan lewat form di samping.</div>
            @endforelse
        </div>

        <form method="POST" action="{{ route('metode-pembayaran.store') }}" class="card h-fit space-y-4 p-5">
            @csrf
            <h2 class="font-bold text-slate-900">Tambah metode</h2>
            <div>
                <label class="label" for="jenis">Jenis</label>
                <select id="jenis" name="jenis" class="input">
                    @foreach ($jenis as $item)
                        <option value="{{ $item }}" @selected(old('jenis') === $item)>{{ $item }}</option>
                    @endforeach
                </select>
                <x-error name="jenis" />
            </div>
            <div>
                <label class="label" for="nomor">Nomor (rekening / e-wallet)</label>
                <input id="nomor" name="nomor" value="{{ old('nomor') }}" class="input" placeholder="Kosongkan untuk COD">
                <x-error name="nomor" />
            </div>
            <button class="btn btn-primary w-full">Simpan</button>
        </form>
    </div>
</x-layout>
