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
            ['Pembelian', route('admin.pembelian.index'), request()->routeIs('admin.pembelian.*')],
            ['Pengguna', route('admin.pengguna.index'), request()->routeIs('admin.pengguna.*')],
            ['Katalog', route('home'), request()->routeIs('home', 'pakaian.show')],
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
<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-800 antialiased">
    <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3">
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('home') }}" class="flex items-center gap-2 text-lg font-bold text-stone-900">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-amber-600 text-white">T</span>
                {{ config('app.name') }}
                @if ($isAdmin)
                    <span class="rounded bg-stone-900 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-white">Admin</span>
                @endif
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                @foreach ($menu as [$label, $url, $active])
                    <a href="{{ $url }}" class="rounded-lg px-3 py-2 text-sm font-medium {{ $active ? 'bg-amber-100 text-amber-800' : 'text-stone-600 hover:bg-stone-100' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    @unless ($isAdmin)
                        <a href="{{ route('cart.index') }}" class="btn btn-outline btn-sm relative">
                            Keranjang
                            @if (\App\Support\Cart::count() > 0)
                                <span class="rounded-full bg-amber-600 px-1.5 text-[11px] text-white">{{ \App\Support\Cart::count() }}</span>
                            @endif
                        </a>
                    @endunless
                    <a href="{{ route('pengaturan.index') }}" class="hidden items-center gap-2 rounded-lg px-2 py-1 hover:bg-stone-100 sm:flex">
                        <img src="{{ $user->profil_src }}" alt="Foto profil" class="h-8 w-8 rounded-full object-cover">
                        <span class="max-w-[8rem] truncate text-sm font-medium">{{ $user->user_fullname }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button class="btn btn-dark btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth

                <button type="button" data-menu-toggle class="btn btn-outline btn-sm md:hidden" aria-label="Menu">Menu</button>
            </div>
        </div>

        <div data-menu class="hidden border-t border-stone-200 bg-white px-4 py-2 md:hidden">
            @foreach ($menu as [$label, $url, $active])
                <a href="{{ $url }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ $active ? 'bg-amber-100 text-amber-800' : 'text-stone-600' }}">{{ $label }}</a>
            @endforeach
            @auth
                <a href="{{ route('pengaturan.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-stone-600">Pengaturan Akun</a>
                <form method="POST" action="{{ route('logout') }}" class="px-3 py-2">
                    @csrf
                    <button class="btn btn-dark btn-sm w-full">Keluar</button>
                </form>
            @endauth
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:py-8">
        <x-alert />
        {{ $slot }}
    </main>

    <footer class="border-t border-stone-200 bg-white py-6 text-center text-sm text-stone-500">
        &copy; {{ date('Y') }} {{ config('app.name') }} &middot; Pakaian thrift pilihan dari Kota Malang
    </footer>
</body>
</html>
