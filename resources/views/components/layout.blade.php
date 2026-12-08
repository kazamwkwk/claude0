@props(['title' => null])
@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin();
    $menu = [];

    if ($isAdmin) {
        $menu = [
            ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
            ['Pakaian', route('admin.pakaian.index'), request()->routeIs('admin.pakaian.*')],
            ['Kategori', route('admin.kategori.index'), request()->routeIs('admin.kategori.*')],
            ['Ukuran', route('admin.ukuran.index'), request()->routeIs('admin.ukuran.*')],
            ['Kondisi', route('admin.kondisi.index'), request()->routeIs('admin.kondisi.*')],
            ['Pembelian', route('admin.pembelian.index'), request()->routeIs('admin.pembelian.*')],
            ['Laporan', route('admin.laporan.index'), request()->routeIs('admin.laporan.*')],
            ['Pengguna', route('admin.pengguna.index'), request()->routeIs('admin.pengguna.*')],
            ['Lihat Katalog', route('home'), request()->routeIs('home', 'pakaian.show')],
        ];
    } else {
        $menu[] = ['Katalog', route('home'), request()->routeIs('home', 'pakaian.show')];
        if ($user) {
            $menu[] = ['Pembelian', route('pembelian.index'), request()->routeIs('pembelian.*')];
            $menu[] = ['Metode Bayar', route('metode-pembayaran.index'), request()->routeIs('metode-pembayaran.*')];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' - ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-salju font-sans text-slate-800 antialiased">
@if (request()->routeIs('login', 'register', 'admin.login'))
    <main class="flex flex-1 flex-col items-center justify-center p-4">
        <a href="{{ route('home') }}" class="mb-5 bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-2xl font-extrabold text-transparent">{{ config('app.name') }}</a>
        <div class="w-full max-w-lg">
            <x-alert />
            {{ $slot }}
        </div>
    </main>
@else
    <header class="bg-gradient-to-r from-blue-600 to-violet-600 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-3 px-4 py-3">
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('home') }}" class="mr-auto text-xl font-extrabold">
                {{ config('app.name') }}
                @if ($isAdmin)
                    <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs font-semibold">Admin</span>
                @endif
            </a>
            @auth
                @unless ($isAdmin)
                    <a href="{{ route('cart.index') }}" class="btn btn-outline btn-sm">
                        Keranjang
                        @if (\App\Support\Cart::count() > 0)
                            <span class="rounded-full bg-violet-600 px-1.5 text-[11px] text-white">{{ \App\Support\Cart::count() }}</span>
                        @endif
                    </a>
                @endunless
                <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-2" title="Pengaturan Akun">
                    <img src="{{ $user->profil_src }}" alt="Foto profil" class="h-8 w-8 rounded-full bg-white object-cover">
                    <span class="hidden max-w-[8rem] truncate text-sm font-semibold sm:inline">{{ $user->user_fullname }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm border border-white/60 text-white hover:bg-white/15">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm border border-white/60 text-white hover:bg-white/15">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-outline btn-sm">Daftar</a>
            @endauth
        </div>
    </header>
    <nav class="border-b border-blue-100 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap gap-1 px-4 py-2">
            @foreach ($menu as [$label, $url, $active])
                <a href="{{ $url }}" class="rounded-full px-3.5 py-1.5 text-sm font-semibold {{ $active ? 'bg-violet-100 text-violet-700' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-700' }}">{{ $label }}</a>
            @endforeach
        </div>
    </nav>
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:py-8">
        <x-alert />
        {{ $slot }}
    </main>
    <footer class="border-t border-blue-100 bg-white py-6 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} {{ config('app.name') }} &middot; Pakaian thrift pilihan dari Kota Malang
    </footer>
@endif
</body>
</html>
