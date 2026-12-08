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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-800 antialiased">
@if (request()->routeIs('login', 'register', 'admin.login'))
    <main class="flex min-h-screen items-center justify-center p-4 {{ request()->routeIs('admin.login') ? 'bg-stone-900' : '' }}">
        <div class="w-full max-w-lg">
            <x-alert />
            {{ $slot }}
        </div>
    </main>
@elseif ($isAdmin)
    <div class="lg:flex">
        <div class="flex items-center justify-between bg-stone-900 px-4 py-3 text-white lg:hidden">
            <span class="font-extrabold">THRIFT<span class="text-amber-500">.ADMIN</span></span>
            <button type="button" data-menu-toggle class="btn btn-outline btn-sm">Menu</button>
        </div>
        <aside data-menu class="hidden flex-col bg-stone-900 p-4 text-stone-300 lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-64 lg:shrink-0 lg:overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="mb-6 hidden items-center gap-3 lg:flex">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-600 font-bold text-white">T</span>
                <span class="text-lg font-extrabold text-white">THRIFT<span class="text-amber-500">.ADMIN</span></span>
            </a>
            <nav class="flex-1 space-y-1">
                @foreach ($menu as [$label, $url, $active])
                    <a href="{{ $url }}" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ $active ? 'bg-amber-600 text-white' : 'hover:bg-stone-800 hover:text-white' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <a href="{{ route('pengaturan.index') }}" class="mt-4 flex items-center gap-2 border-t border-stone-800 pt-4 text-sm font-semibold text-white">
                <img src="{{ $user->profil_src }}" alt="Foto profil" class="h-8 w-8 rounded-full object-cover">
                <span class="truncate">{{ $user->user_fullname }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="btn btn-outline btn-sm w-full">Keluar</button>
            </form>
        </aside>
        <main class="min-w-0 flex-1 p-4 sm:p-8">
            <x-alert />
            {{ $slot }}
        </main>
    </div>
@else
    <div class="bg-stone-900 px-4 py-2 text-center text-xs font-medium text-white">
        Pakaian Thrift Terkurasi <span class="font-semibold text-amber-400">Siap Pakai &amp; Berkualitas</span> &bull; Dari Kota Malang
    </div>
    <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-3 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-600 font-extrabold text-white shadow-md">T</span>
                <span>
                    <span class="block text-lg font-extrabold leading-tight text-stone-900">THRIFT<span class="text-amber-600">.MLG</span></span>
                    <span class="hidden text-[10px] font-bold uppercase tracking-widest text-stone-500 sm:block">Kota Malang</span>
                </span>
            </a>
            <nav class="hidden items-center gap-8 md:flex">
                @foreach ($menu as [$label, $url, $active])
                    <a href="{{ $url }}" class="text-sm font-semibold {{ $active ? 'text-amber-600' : 'text-stone-600 hover:text-amber-600' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('cart.index') }}" class="btn btn-outline btn-sm">
                        Keranjang
                        @if (\App\Support\Cart::count() > 0)
                            <span class="rounded-full bg-amber-600 px-1.5 text-[11px] text-white">{{ \App\Support\Cart::count() }}</span>
                        @endif
                    </a>
                    <a href="{{ route('pengaturan.index') }}" class="hidden items-center gap-2 sm:flex">
                        <img src="{{ $user->profil_src }}" alt="Foto profil" class="h-8 w-8 rounded-full object-cover">
                        <span class="max-w-[8rem] truncate text-sm font-semibold">{{ $user->user_fullname }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button class="btn btn-dark btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">Daftar</a>
                @endauth
                <button type="button" data-menu-toggle class="btn btn-outline btn-sm md:hidden">Menu</button>
            </div>
        </div>
        <div data-menu class="hidden border-t border-stone-200 px-4 py-2 md:hidden">
            @foreach ($menu as [$label, $url, $active])
                <a href="{{ $url }}" class="block py-2 text-sm font-semibold">{{ $label }}</a>
            @endforeach
            @guest
                <a href="{{ route('register') }}" class="block py-2 text-sm font-semibold">Daftar</a>
            @endguest
            @auth
                <a href="{{ route('pengaturan.index') }}" class="block py-2 text-sm font-semibold">Pengaturan Akun</a>
                <form method="POST" action="{{ route('logout') }}" class="py-2">
                    @csrf
                    <button class="btn btn-dark btn-sm w-full">Keluar</button>
                </form>
            @endauth
        </div>
    </header>
    <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:py-8">
        <x-alert />
        {{ $slot }}
    </main>
    <footer class="border-t border-stone-200 bg-white py-6 text-center text-sm text-stone-500">
        &copy; {{ date('Y') }} {{ config('app.name') }} &middot; Pakaian thrift pilihan dari Kota Malang
    </footer>
@endif
</body>
</html>
