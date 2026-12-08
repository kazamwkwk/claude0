<x-layout title="Login Admin">
    <form method="POST" action="{{ route('admin.login.action') }}" class="card space-y-4 p-8">
        @csrf
        <div class="text-center">
            <p class="text-xs font-bold uppercase text-violet-600">Panel Admin</p>
            <h1 class="text-2xl font-extrabold text-slate-900">Portal Administrator</h1>
        </div>
        <div>
            <label class="label" for="username">Username admin</label>
            <input id="username" name="username" value="{{ old('username') }}" class="input" required autofocus>
            <x-error name="username" />
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <input id="password" type="password" name="password" class="input" required>
            <x-error name="password" />
        </div>
        <button class="btn btn-primary w-full">Masuk ke panel admin</button>
    </form>
</x-layout>
