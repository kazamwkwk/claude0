<x-layout :title="'Pembelian #'.$pembelian->pembelian_id">
    <a href="{{ route('admin.pembelian.index') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-800">&larr; Data pembelian</a>
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Pembelian #{{ $pembelian->pembelian_id }}</h1>

    <div class="card mb-4 grid gap-4 p-5 text-sm sm:grid-cols-3">
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Pembeli</p>
            <p class="font-semibold text-slate-900">{{ $pembelian->user->user_fullname }}</p>
            <p>{{ $pembelian->user->user_nohp }} &middot; {{ $pembelian->user->user_email }}</p>
            <p class="text-slate-500">{{ $pembelian->user->user_alamat }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Tanggal</p>
            <p class="font-semibold text-slate-900">{{ $pembelian->pembelian_tanggal->format('d M Y H:i') }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Pembayaran</p>
            <p class="font-semibold text-slate-900">{{ $pembelian->metodePembayaran?->label ?? '-' }}</p>
        </div>
    </div>

    <div class="card mb-4 flex flex-wrap items-center gap-2 p-4">
        <p class="mr-auto text-sm">Status: <strong>{{ $pembelian->pembelian_status }}</strong></p>
        @foreach ($pembelian->pilihanAdmin() as $status)
            <form method="POST" action="{{ route('admin.pembelian.status', $pembelian) }}" data-confirm="Ubah status pesanan?">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $status }}">
                <button class="btn btn-sm {{ $status === 'Dibatalkan' ? 'btn-danger' : 'btn-primary' }}">
                    {{ ['Diproses' => 'Konfirmasi & proses', 'Dikirim' => 'Tandai dikirim', 'Dibatalkan' => 'Batalkan'][$status] }}
                </button>
            </form>
        @endforeach
    </div>
    <x-pembelian-detail :pembelian="$pembelian" />
</x-layout>
