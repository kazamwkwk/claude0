<x-layout title="Checkout">
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Checkout</h1>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="card p-5">
                <h2 class="mb-3 font-bold text-slate-900">Alamat pengiriman</h2>
                <p class="font-medium">{{ auth()->user()->user_fullname }} &middot; {{ auth()->user()->user_nohp }}</p>
                <p class="text-sm text-slate-600">{{ auth()->user()->user_alamat }}</p>
                <a href="{{ route('pengaturan.index') }}" class="mt-2 inline-block text-sm text-violet-700 hover:underline">Ubah data akun</a>
            </div>

            <div class="card p-5">
                <h2 class="mb-3 font-bold text-slate-900">Metode pembayaran</h2>
                @if ($metode->isEmpty())
                    <p class="text-sm text-slate-600">Kamu belum punya metode pembayaran.</p>
                    <a href="{{ route('metode-pembayaran.index') }}" class="btn btn-primary btn-sm mt-3">Tambah metode pembayaran</a>
                @else
                    <form id="form-checkout" method="POST" action="{{ route('checkout.store') }}" class="space-y-2">
                        @csrf
                        @foreach ($metode as $item)
                            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3 hover:bg-blue-50">
                                <input type="radio" name="metode_pembayaran_id" value="{{ $item->metode_pembayaran_id }}" @checked(old('metode_pembayaran_id') == $item->metode_pembayaran_id) class="accent-violet-600">
                                <span class="text-sm font-medium">{{ $item->label }}</span>
                            </label>
                        @endforeach
                        <x-error name="metode_pembayaran_id" />
                    </form>
                @endif
            </div>

            <div class="card divide-y divide-slate-100">
                @foreach ($items as $item)
                    <div class="flex items-center gap-3 p-3">
                        <img src="{{ $item['pakaian']->gambar_src }}" alt="" class="h-14 w-14 rounded-lg object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $item['pakaian']->pakaian_nama }}</p>
                            <p class="text-xs text-slate-500">{{ $item['jumlah'] }} x Rp {{ number_format($item['pakaian']->pakaian_harga, 0, ',', '.') }}</p>
                        </div>
                        <p class="text-sm font-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="card h-fit p-5">
            <h2 class="font-bold text-slate-900">Total pembayaran</h2>
            <p class="mt-2 text-2xl font-bold text-slate-900">Rp {{ number_format($total, 0, ',', '.') }}</p>
            <button type="submit" form="form-checkout" class="btn btn-primary mt-4 w-full" @disabled($metode->isEmpty())>Buat pembelian</button>
            <a href="{{ route('cart.index') }}" class="btn btn-outline mt-2 w-full">Kembali ke keranjang</a>
        </aside>
    </div>
</x-layout>
