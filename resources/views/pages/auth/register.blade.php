<x-layout title="Daftar">
    <div class="mx-auto max-w-xl">
        <form method="POST" action="{{ route('register.action') }}" class="card space-y-4 p-6">
            @csrf
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Buat akun</h1>
                <p class="text-sm text-slate-500">Daftar sebagai pembeli di Toko Thrift.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="username">Username</label>
                    <input id="username" name="username" value="{{ old('username') }}" class="input">
                    <x-error name="username" />
                </div>
                <div>
                    <label class="label" for="fullname">Nama lengkap</label>
                    <input id="fullname" name="fullname" value="{{ old('fullname') }}" class="input">
                    <x-error name="fullname" />
                </div>
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="input">
                    <x-error name="email" />
                </div>
                <div>
                    <label class="label" for="nohp">No. HP</label>
                    <input id="nohp" name="nohp" value="{{ old('nohp') }}" placeholder="08xxxxxxxxxx" class="input">
                    <x-error name="nohp" />
                </div>
            </div>
            <div>
                <label class="label" for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" class="input">{{ old('alamat') }}</textarea>
                <x-error name="alamat" />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="password">Password</label>
                    <input id="password" type="password" name="password" class="input">
                    <x-error name="password" />
                </div>
                <div>
                    <label class="label" for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="input">
                </div>
            </div>
            <button class="btn btn-primary w-full">Daftar</button>
            <p class="text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-violet-700 hover:underline">Masuk</a></p>
        </form>
    </div>
</x-layout>
