@php $edit = $pakaian->exists; @endphp
<x-layout :title="$edit ? 'Edit Pakaian' : 'Tambah Pakaian'">
    <div class="mx-auto max-w-2xl">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $edit ? route('admin.pakaian.update', $pakaian) : route('admin.pakaian.store') }}"
              class="card space-y-4 p-6">
            @csrf
            @if ($edit) @method('PUT') @endif

            <h1 class="text-xl font-bold text-stone-900">{{ $edit ? 'Edit pakaian' : 'Tambah pakaian' }}</h1>

            <div>
                <label class="label" for="nama">Nama pakaian</label>
                <input id="nama" name="nama" value="{{ old('nama', $pakaian->pakaian_nama) }}" class="input">
                <x-error name="nama" />
            </div>

            <div>
                <label class="label" for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="input">
                    <option value="">- Pilih kategori -</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->kategori_pakaian_id }}" @selected(old('kategori_id', $pakaian->pakaian_kategori_pakaian_id) == $item->kategori_pakaian_id)>{{ $item->kategori_pakaian_nama }}</option>
                    @endforeach
                </select>
                <x-error name="kategori_id" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ([['ukuran', 'Ukuran', 'ukuran_pakaian', \App\Models\UkuranPakaian::all()], ['kondisi', 'Kondisi', 'kondisi_barang', \App\Models\KondisiBarang::all()]] as [$nama, $label, $tabel, $pilihan])
                    <div>
                        <label class="label" for="{{ $nama }}_id">{{ $label }}</label>
                        <select id="{{ $nama }}_id" name="{{ $nama }}_id" class="input">
                            <option value="">- Pilih {{ strtolower($label) }} -</option>
                            @foreach ($pilihan as $item)
                                <option value="{{ $item->getKey() }}" @selected(old($nama.'_id', $pakaian->{'pakaian_'.$tabel.'_id'}) == $item->getKey())>{{ $item->{$tabel.'_nama'} }}</option>
                            @endforeach
                        </select>
                        <x-error name="{{ $nama }}_id" />
                    </div>
                @endforeach
                <div>
                    <label class="label" for="harga">Harga (Rp)</label>
                    <input id="harga" type="number" min="0" name="harga" value="{{ old('harga', $pakaian->pakaian_harga) }}" class="input">
                    <x-error name="harga" />
                </div>
                <div>
                    <label class="label" for="stok">Stok</label>
                    <input id="stok" type="number" min="0" name="stok" value="{{ old('stok', $pakaian->pakaian_stok) }}" class="input">
                    <x-error name="stok" />
                </div>
            </div>

            <div>
                <label class="label" for="gambar">Gambar {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
                @if ($edit)
                    <img src="{{ $pakaian->gambar_src }}" alt="" class="mb-2 h-28 w-28 rounded-lg object-cover">
                @endif
                <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp" class="input">
                <x-error name="gambar" />
            </div>

            <div class="flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.pakaian.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</x-layout>
