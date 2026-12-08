<x-layout title="Pengaturan Akun">
    <h1 class="mb-4 text-2xl font-bold text-slate-900">Pengaturan Akun</h1>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card h-fit p-5 text-center">
            <img src="{{ $user->profil_src }}" alt="Foto profil" class="mx-auto h-32 w-32 rounded-full object-cover ring-4 ring-violet-100">
            <p class="mt-3 font-bold text-slate-900">{{ $user->user_fullname }}</p>
            <p class="text-sm text-slate-500">{{ '@'.$user->user_username }} &middot; {{ $user->user_level }}</p>

            <form method="POST" action="{{ route('pengaturan.foto') }}" enctype="multipart/form-data" class="mt-4 space-y-2 text-left">
                @csrf
                <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" class="input text-xs">
                <x-error name="foto" />
                <button class="btn btn-dark btn-sm w-full">Unggah foto baru</button>
            </form>

            @if (str_starts_with($user->user_profil_url, 'uploads/'))
                <form method="POST" action="{{ route('pengaturan.foto.destroy') }}" data-confirm="Hapus foto profil?" class="mt-2">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm w-full text-red-600 hover:bg-red-50">Hapus foto</button>
                </form>
            @endif
        </div>

        <div class="space-y-6 lg:col-span-2">
            <form method="POST" action="{{ route('pengaturan.profil') }}" class="card space-y-4 p-5">
                @csrf @method('PATCH')
                <h2 class="font-bold text-slate-900">Data profil</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="username">Username</label>
                        <input id="username" name="username" value="{{ old('username', $user->user_username) }}" class="input">
                        <x-error name="username" />
                    </div>
                    <div>
                        <label class="label" for="fullname">Nama lengkap</label>
                        <input id="fullname" name="fullname" value="{{ old('fullname', $user->user_fullname) }}" class="input">
                        <x-error name="fullname" />
                    </div>
                    <div>
                        <label class="label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->user_email) }}" class="input">
                        <x-error name="email" />
                    </div>
                    <div>
                        <label class="label" for="nohp">No. HP</label>
                        <input id="nohp" name="nohp" value="{{ old('nohp', $user->user_nohp) }}" class="input">
                        <x-error name="nohp" />
                    </div>
                </div>
                <div>
                    <label class="label" for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2" class="input">{{ old('alamat', $user->user_alamat) }}</textarea>
                    <x-error name="alamat" />
                </div>
                <button class="btn btn-primary">Simpan profil</button>
            </form>

            <form method="POST" action="{{ route('pengaturan.password') }}" class="card space-y-4 p-5">
                @csrf @method('PATCH')
                <h2 class="font-bold text-slate-900">Ganti password</h2>
                <div>
                    <label class="label" for="password_lama">Password lama</label>
                    <input id="password_lama" type="password" name="password_lama" class="input">
                    <x-error name="password_lama" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="password">Password baru</label>
                        <input id="password" type="password" name="password" class="input">
                        <x-error name="password" />
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">Konfirmasi password baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input">
                    </div>
                </div>
                <button class="btn btn-dark">Ubah password</button>
            </form>
        </div>
    </div>
</x-layout>
