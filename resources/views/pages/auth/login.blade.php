<x-layout title="Masuk">
    <div class="mx-auto max-w-md">
        <form method="POST" action="{{ route('login.action') }}" class="card space-y-4 p-6">
            @csrf
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Masuk</h1>
                <p class="text-sm text-slate-500">Masuk untuk mulai berbelanja atau mengelola toko.</p>
            </div>
            <div>
                <label class="label" for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" autofocus class="input">
                <x-error name="username" />
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input id="password" type="password" name="password" class="input">
                <x-error name="password" />
            </div>
            <button class="btn btn-primary w-full">Masuk</button>
            <p class="text-center text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-violet-700 hover:underline">Daftar</a></p>
        </form>
    </div>
</x-layout>
