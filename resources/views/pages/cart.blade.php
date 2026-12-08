<x-layout title="Keranjang">
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Keranjang Belanja</h1>

    @if ($items->isEmpty())
        <div class="card p-10 text-center">
            <p class="text-slate-500">Keranjangmu masih kosong.</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-4">Mulai belanja</a>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-3 lg:col-span-2">
                @foreach ($items as $item)
                    @php $pakaian = $item['pakaian']; @endphp
                    <div class="card flex gap-3 p-3 sm:gap-4 sm:p-4">
                        <img src="{{ $pakaian->gambar_src }}" alt="" class="h-20 w-20 shrink-0 rounded-lg object-cover sm:h-24 sm:w-24">
                        <div class="flex min-w-0 flex-1 flex-col">
                            <a href="{{ route('pakaian.show', $pakaian) }}" class="truncate font-semibold text-slate-900 hover:text-violet-700">{{ $pakaian->pakaian_nama }}</a>
                            <span class="text-sm text-slate-500">Rp {{ number_format($pakaian->pakaian_harga, 0, ',', '.') }} &middot; stok {{ $pakaian->pakaian_stok }}</span>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('cart.update', $pakaian) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1" max="{{ $pakaian->pakaian_stok }}" class="input !w-20 !py-1">
                                    <button class="btn btn-outline btn-sm">Ubah</button>
                                </form>
                                <form method="POST" action="{{ route('cart.remove', $pakaian) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <div class="text-right text-sm font-bold text-slate-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <aside class="card h-fit p-5">
                <h2 class="font-bold text-slate-900">Ringkasan</h2>
                <div class="mt-3 flex justify-between text-sm text-slate-600">
                    <span>Total item</span><span>{{ $items->sum('jumlah') }}</span>
                </div>
                <div class="mt-2 flex justify-between text-lg font-bold text-slate-900">
                    <span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn btn-primary mt-4 w-full">Lanjut ke checkout</a>
            </aside>
        </div>
    @endif
</x-layout>
