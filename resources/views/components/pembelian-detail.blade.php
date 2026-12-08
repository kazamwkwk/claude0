@props(['pembelian'])
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200">
            <thead class="bg-stone-50">
                <tr>
                    <th class="th">Pakaian</th>
                    <th class="th text-right">Harga</th>
                    <th class="th text-right">Jumlah</th>
                    <th class="th text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($pembelian->detail as $detail)
                    <tr>
                        <td class="td">
                            <div class="flex items-center gap-3">
                                <img src="{{ $detail->pakaian->gambar_src }}" alt="" class="h-12 w-12 rounded-lg object-cover">
                                <span class="font-medium text-stone-900">{{ $detail->pakaian->pakaian_nama }}</span>
                            </div>
                        </td>
                        <td class="td text-right">Rp {{ number_format($detail->pembelian_detail_total_harga / max($detail->pembelian_detail_jumlah, 1), 0, ',', '.') }}</td>
                        <td class="td text-right">{{ $detail->pembelian_detail_jumlah }}</td>
                        <td class="td text-right font-semibold">Rp {{ number_format($detail->pembelian_detail_total_harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-stone-50">
                <tr>
                    <td colspan="3" class="td text-right font-semibold">Total</td>
                    <td class="td text-right text-base font-bold text-stone-900">Rp {{ number_format($pembelian->pembelian_total_harga, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
