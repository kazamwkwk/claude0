@props(['title' => null])
@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin();
    $isAuthPage = request()->routeIs('login', 'register', 'admin.login');
    $menu = [];

    if ($isAdmin) {
        $menu = [
            'Utama' => [
                ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard')],
                ['Pembelian', route('admin.pembelian.index'), request()->routeIs('admin.pembelian.*')],
                ['Laporan', route('admin.laporan.index'), request()->routeIs('admin.laporan.*')],
            ],
            'Data master' => [
                ['Pakaian', route('admin.pakaian.index'), request()->routeIs('admin.pakaian.*')],
                ['Kategori', route('admin.kategori.index'), request()->routeIs('admin.kategori.*')],
                ['Ukuran', route('admin.ukuran.index'), request()->routeIs('admin.ukuran.*')],
                ['Kondisi', route('admin.kondisi.index'), request()->routeIs('admin.kondisi.*')],
                ['Pengguna', route('admin.pengguna.index'), request()->routeIs('admin.pengguna.*')],
            ],
            'Toko' => [
                ['Lihat katalog', route('home'), request()->routeIs('home', 'pakaian.show')],
            ],
        ];
    } elseif ($user) {
        $menu = [
            ['Pembelian saya', route('pembelian.index'), request()->routeIs('pembelian.*')],
            ['Metode bayar', route('metode-pembayaran.index'), request()->routeIs('metode-pembayaran.*')],
            ['Pengaturan', route('pengaturan.index'), request()->routeIs('pengaturan.*')],
        ];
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
<body class="min-h-screen bg-salju font-sans text-slate-800 antialiased">
@if ($isAuthPage)
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-blue-100 via-white to-violet-200 p-12 lg:flex">
            <div class="absolute -left-20 top-1/3 h-72 w-72 rounded-full bg-blue-300/30 blur-3xl"></div>
            <div class="absolute -right-16 bottom-10 h-80 w-80 rounded-full bg-violet-400/30 blur-3xl"></div>
            <a href="{{ route('home') }}" class="relative text-2xl font-black tracking-tight text-violet-700">{{ config('app.name') }}</a>
            <div class="relative">
                <h2 class="text-4xl font-black leading-tight text-slate-900">Pakaian thrift<br>pilihan, <span class="bg-gradient-to-r from-blue-600 to-violet-600 bg-clip-text text-transparent">harga bersahabat.</span></h2>
                <p class="mt-3 max-w-sm text-slate-600">Belanja pakaian preloved berkualitas dari Kota Malang dengan lebih ramah di kantong dan bumi.</p>
            </div>
            <p class="relative text-sm text-slate-500">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </aside>
        <main class="flex flex-col items-center justify-center p-5 sm:p-10">
            <a href="{{ route('home') }}" class="mb-6 text-2xl font-black text-violet-700 lg:hidden">{{ config('app.name') }}</a>
            <div class="w-full max-w-md">
                <x-alert />
                {{ $slot }}
            </div>
        </main>
    </div>
@elseif ($isAdmin)
    <div class="min-h-screen lg:flex">
        {{-- Sidebar admin (terang) --}}
        <aside class="border-b border-blue-100 bg-white lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:shrink-0 lg:overflow-y-auto lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-5 py-4 lg:block">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <span class="block text-xl font-black tracking-tight text-violet-700">{{ config('app.name') }}</span>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-blue-500">Panel admin</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                    @csrf
                    <button class="btn btn-outline btn-sm">Keluar</button>
                </form>
            </div>
            <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:block lg:space-y-5 lg:px-4 lg:pb-6">
                @foreach ($menu as $grup => $items)
                    <div class="flex shrink-0 gap-1 lg:block lg:space-y-1">
                        <p class="hidden px-3 pb-1 text-[11px] font-bold uppercase tracking-widest text-slate-400 lg:block">{{ $grup }}</p>
                        @foreach ($items as [$label, $url, $active])
                            <a href="{{ $url }}" class="block whitespace-nowrap rounded-xl px-3.5 py-2 text-sm font-semibold {{ $active ? 'bg-gradient-to-r from-blue-50 to-violet-100 text-violet-700 lg:border-l-4 lg:border-violet-500' : 'text-slate-600 hover:bg-blue-50 hover:text-blue-700' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <div class="hidden items-center justify-end gap-3 border-b border-blue-100 bg-white/70 px-8 py-3 backdrop-blur lg:flex">
                <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-2">
                    <img src="{{ $user->profil_src }}" alt="Foto profil" class="h-9 w-9 rounded-full object-cover ring-2 ring-violet-200">
                    <span class="text-sm font-semibold text-slate-700">{{ $user->user_fullname }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline btn-sm">Keluar</button>
                </form>
            </div>
            <main class="w-full flex-1 p-4 sm:p-6 lg:p-8">
                <x-alert />
                {{ $slot }}
            </main>
        </div>
    </div>
@else
    <header class="sticky top-0 z-40 border-b border-blue-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="text-xl font-black tracking-tight text-violet-700">{{ config('app.name') }}</a>

            <form method="GET" action="{{ route('home') }}" class="mx-auto hidden w-full max-w-md md:block">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pakaian thrift..." class="input rounded-full bg-salju py-2 pl-5">
            </form>

            <div class="ml-auto flex items-center gap-2 md:ml-0">
                @auth
                    <a href="{{ route('cart.index') }}" class="btn btn-outline btn-sm">
                        Keranjang
                        @if (\App\Support\Cart::count() > 0)
                            <span class="rounded-full bg-violet-600 px-1.5 text-[11px] text-white">{{ \App\Support\Cart::count() }}</span>
                        @endif
                    </a>
                    <a href="{{ route('pengaturan.index') }}" title="Pengaturan Akun">
                        <img src="{{ $user->profil_src }}" alt="Foto profil" class="h-9 w-9 rounded-full object-cover ring-2 ring-violet-200">
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
        @if ($menu)
            <nav class="border-t border-blue-50 bg-salju-2/60">
                <div class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-4 py-1.5 sm:px-6">
                    <a href="{{ route('home') }}" class="whitespace-nowrap rounded-full px-3.5 py-1 text-sm font-medium {{ request()->routeIs('home', 'pakaian.show') ? 'bg-white text-violet-700 shadow-sm' : 'text-slate-600 hover:text-violet-700' }}">Katalog</a>
                    @foreach ($menu as [$label, $url, $active])
                        <a href="{{ $url }}" class="whitespace-nowrap rounded-full px-3.5 py-1 text-sm font-medium {{ $active ? 'bg-white text-violet-700 shadow-sm' : 'text-slate-600 hover:text-violet-700' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </nav>
        @endif
    </header>
    <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
        <x-alert />
        {{ $slot }}
    </main>
    <footer class="mt-8 border-t border-blue-100 bg-white">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:px-6 md:grid-cols-3">
            <div>
                <p class="text-lg font-black text-violet-700">{{ config('app.name') }}</p>
                <p class="mt-1 text-sm text-slate-500">Pakaian thrift pilihan dari Kota Malang.</p>
            </div>
            <div class="text-sm text-slate-500">
                <p class="mb-1 font-semibold text-slate-700">Belanja</p>
                <a href="{{ route('home') }}" class="block hover:text-violet-700">Katalog pakaian</a>
                @auth <a href="{{ route('pembelian.index') }}" class="block hover:text-violet-700">Pembelian saya</a> @endauth
            </div>
            <p class="text-sm text-slate-400 md:text-right">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </div>
    </footer>
@endif
</body>
</html>
