<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Koperasi SMPK St. Agnes') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen overflow-x-hidden" x-data="{ mobileMenuOpen: false }">

    @php
        $isHome = request()->routeIs('home');
        $isAdmin = Auth::check() && in_array(Auth::user()->role, ['admin', 'super_admin']);
        $cartCount = (!$isAdmin && session()->has('cart'))
            ? collect(session('cart'))->sum('quantity')
            : 0;
    @endphp

    <!-- Floating Toast Notifikasi (Desktop & Mobile) -->
    @if(session('cart_added'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="fixed bottom-5 right-4 left-4 sm:left-auto sm:w-96 z-50 bg-blue-950 text-white p-4 rounded-2xl shadow-2xl border-2 border-amber-400 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-amber-400 text-blue-950 flex items-center justify-center shrink-0 font-extrabold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <p class="text-xs font-bold leading-snug">{{ session('cart_added') }}</p>
            </div>
            <a href="{{ route('cart.index') }}"
               class="shrink-0 px-3 py-2 bg-amber-400 hover:bg-amber-300 text-blue-950 text-[11px] font-extrabold rounded-xl transition">
                Keranjang ({{ $cartCount }})
            </a>
        </div>
    @endif

    <!-- Transparent Glassmorphism Navbar (Ikut ter-scroll ke atas) -->
    <header class="absolute top-4 inset-x-0 z-40 px-4 sm:px-6 lg:px-8 pointer-events-none">
        <nav class="max-w-7xl mx-auto backdrop-blur-md rounded-2xl px-4 sm:px-6 py-3 pointer-events-auto transition {{ $isHome ? 'bg-white/10 border border-white/20 text-white' : 'bg-white/60 border border-slate-200/80 text-blue-950' }}">
            <div class="flex items-center justify-between gap-3">

                <!-- Brand Logo & Nama Sekolah -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0 group">
                    <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes"
                         class="w-9 h-9 sm:w-10 sm:h-10 object-contain rounded-xl bg-white p-1 shadow-sm group-hover:scale-105 transition">
                    <div>
                        <span class="block text-xs sm:text-base font-extrabold leading-tight {{ $isHome ? 'text-white' : 'text-blue-950' }}">
                            Koperasi St. Agnes
                        </span>
                        <span class="block text-[9px] sm:text-[10px] font-bold uppercase tracking-wider {{ $isHome ? 'text-amber-300' : 'text-amber-600' }}">
                            SMPK Santa Agnes Surabaya
                        </span>
                    </div>
                </a>

                <!-- Menu Navigasi Tengah (Desktop) -->
                <div class="hidden md:flex items-center gap-1.5 p-1 rounded-xl border {{ $isHome ? 'bg-white/10 border-white/15' : 'bg-slate-200/60 border-slate-200/70' }}">
                    <a href="{{ route('home') }}"
                       class="px-4 py-2 rounded-lg text-xs font-bold transition {{ request()->routeIs('home') ? 'bg-amber-400 text-blue-950 shadow-sm' : ($isHome ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-slate-700 hover:text-blue-950') }}">
                        Beranda
                    </a>
                    <a href="{{ route('explore') }}"
                       class="px-4 py-2 rounded-lg text-xs font-bold transition {{ request()->routeIs('explore') || request()->routeIs('products.show') ? 'bg-blue-950 text-amber-400 shadow-sm' : ($isHome ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-slate-700 hover:text-blue-950') }}">
                        Katalog Barang
                    </a>
                    @if(Auth::check() && !$isAdmin)
                        <a href="{{ route('history.index') }}"
                           class="px-4 py-2 rounded-lg text-xs font-bold transition {{ request()->routeIs('history.*') ? 'bg-blue-950 text-amber-400 shadow-sm' : ($isHome ? 'text-white/90 hover:text-white hover:bg-white/10' : 'text-slate-700 hover:text-blue-950') }}">
                            Riwayat Belanja
                        </a>
                    @endif
                </div>

                <!-- Menu Kanan (Desktop) -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if($isAdmin)
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-wider {{ $isHome ? 'bg-amber-400/20 text-amber-300 border border-amber-400/30' : 'bg-amber-100 text-amber-900' }}">
                                Mode Pratinjau {{ Auth::user()->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                            </span>
                            <a href="{{ route('admin.dashboard') }}"
                               class="px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-blue-950 text-xs font-extrabold rounded-xl transition shadow-sm">
                                &larr; Kembali ke Panel Admin
                            </a>
                        @else
                            <a href="{{ route('cart.index') }}"
                               class="relative inline-flex items-center gap-2 px-4 py-2.5 text-xs font-extrabold rounded-xl transition {{ $cartCount > 0 ? 'bg-amber-400 text-blue-950 shadow-sm' : ($isHome ? 'bg-white/15 hover:bg-amber-400 text-white hover:text-blue-950 border border-white/20' : 'bg-slate-200/80 hover:bg-amber-400 text-blue-950') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <span>Keranjang</span>
                                <span class="px-2 py-0.5 text-[10px] font-extrabold bg-blue-950 text-amber-400 rounded-full">
                                    {{ $cartCount }}
                                </span>
                            </a>

                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" type="button"
                                        class="flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $isHome ? 'bg-white/15 hover:bg-white/25 border border-white/20 text-white' : 'bg-white/80 border border-slate-200 hover:border-blue-900 text-slate-800' }}">
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg class="w-3.5 h-3.5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open" @click.away="open = false" style="display: none;"
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-200/80 py-1.5 z-50 text-slate-800">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Profil Saya
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50">
                                            Keluar (Logout)
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2.5 text-xs font-bold transition {{ $isHome ? 'text-white hover:text-amber-300' : 'text-blue-950 hover:text-amber-600' }}">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-5 py-2.5 text-xs font-extrabold rounded-xl transition shadow-sm {{ $isHome ? 'bg-amber-400 hover:bg-amber-300 text-blue-950' : 'bg-blue-950 hover:bg-blue-900 text-white border-b-2 border-amber-400' }}">
                            Daftar Guru/Siswa
                        </a>
                    @endauth
                </div>

                <!-- Menu Kanan Mobile (Ikon Keranjang + Angka Terlihat Langsung + Hamburger) -->
                <div class="flex md:hidden items-center gap-2">
                    @if(Auth::check() && !$isAdmin)
                        <a href="{{ route('cart.index') }}"
                           class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-extrabold transition {{ $cartCount > 0 ? 'bg-amber-400 text-blue-950' : ($isHome ? 'bg-white/15 text-white border border-white/20' : 'bg-slate-200/80 text-blue-950') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span class="px-1.5 py-0.2 text-[10px] font-extrabold bg-blue-950 text-amber-400 rounded-full">
                                {{ $cartCount }}
                            </span>
                        </a>
                    @endif

                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                            class="p-2 rounded-xl transition {{ $isHome ? 'text-white hover:bg-white/15' : 'text-blue-950 hover:bg-slate-200/60' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Menu Dropdown Mobile -->
            <div x-show="mobileMenuOpen" style="display: none;"
                 class="md:hidden mt-3 pt-3 border-t space-y-1.5 {{ $isHome ? 'border-white/20' : 'border-slate-200/80' }}">
                <a href="{{ route('home') }}"
                   class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ request()->routeIs('home') ? 'bg-amber-400 text-blue-950' : ($isHome ? 'text-white' : 'text-slate-700') }}">
                    Beranda
                </a>
                <a href="{{ route('explore') }}"
                   class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ request()->routeIs('explore') || request()->routeIs('products.show') ? 'bg-blue-950 text-amber-400' : ($isHome ? 'text-white' : 'text-slate-700') }}">
                    Katalog Barang
                </a>

                @auth
                    @if($isAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-xs font-extrabold bg-amber-400 text-blue-950 text-center">
                            &larr; Kembali ke Panel Admin
                        </a>
                    @else
                        <a href="{{ route('cart.index') }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-bold {{ $isHome ? 'text-white' : 'text-slate-700' }}">
                            <span>Keranjang Belanja</span>
                            <span class="px-2 py-0.5 text-[10px] font-extrabold bg-amber-400 text-blue-950 rounded-full">{{ $cartCount }}</span>
                        </a>
                        <a href="{{ route('history.index') }}" class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ $isHome ? 'text-white' : 'text-slate-700' }}">
                            Riwayat Belanja
                        </a>
                        <a href="{{ route('profile.edit') }}" class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ $isHome ? 'text-white' : 'text-slate-700' }}">
                            Profil Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0 pt-1">
                            @csrf
                            <button type="submit" class="w-full text-left px-3.5 py-2 rounded-xl text-xs font-bold {{ $isHome ? 'text-rose-300' : 'text-rose-600' }}">
                                Keluar (Logout)
                            </button>
                        </form>
                    @endif
                @else
                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <a href="{{ route('login') }}"
                           class="py-2 text-center rounded-xl border text-xs font-bold {{ $isHome ? 'border-white/30 text-white' : 'border-slate-300 text-blue-950' }}">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="py-2 text-center rounded-xl text-xs font-extrabold {{ $isHome ? 'bg-amber-400 text-blue-950' : 'bg-blue-950 text-white' }}">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow {{ $isHome ? '' : 'pt-24' }}">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-blue-950 text-blue-200 border-t-4 border-amber-400 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo Sekolah" class="w-8 h-8 object-contain bg-white rounded-lg p-1">
                <span class="font-bold text-white">Koperasi Sekolah SMPK Santa Agnes Surabaya</span>
            </div>
            <p class="text-blue-300/80">&copy; {{ date('Y') }} Koperasi SMPK St. Agnes.</p>
        </div>
    </footer>

</body>
</html>