<x-layout title="Data Pengguna">
    <h1 class="mb-4 text-2xl font-bold text-stone-900">Data Pengguna</h1>

    <form method="GET" class="mb-4 flex gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, atau email..." class="input">
        <button class="btn btn-dark">Cari</button>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="th">Pengguna</th>
                        <th class="th">Email</th>
                        <th class="th">No. HP</th>
                        <th class="th">Alamat</th>
                        <th class="th text-right">Pembelian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($pengguna as $item)
                        <tr>
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->profil_src }}" alt="" class="h-9 w-9 rounded-full object-cover">
                                    <div>
                                        <p class="font-medium text-stone-900">{{ $item->user_fullname }}</p>
                                        <p class="text-xs text-stone-500">{{ '@'.$item->user_username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="td">{{ $item->user_email }}</td>
                            <td class="td">{{ $item->user_nohp }}</td>
                            <td class="td">{{ $item->user_alamat }}</td>
                            <td class="td text-right">{{ $item->pembelian_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td text-center text-stone-500">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $pengguna->links() }}</div>
</x-layout>
