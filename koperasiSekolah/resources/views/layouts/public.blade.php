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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
            background-image:
                radial-gradient(at 0% 0%, rgba(30, 58, 138, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(245, 158, 11, 0.10) 0px, transparent 45%);
            background-attachment: fixed;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar Fixed Glass / Transparan -->
    <header x-data="{
                open: false,
                scrolled: false,
                isHome: {{ request()->routeIs('home') ? 'true' : 'false' }},
                activeNav: '{{ request()->routeIs('explore') ? 'explore' : (request()->routeIs('home') ? 'home' : '') }}',
                init() {
                    this.scrolled = window.scrollY > 20;
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 20;
                    });
                    if (window.location.hash === '#about') this.activeNav = 'about';
                    if (window.location.hash === '#contact') this.activeNav = 'contact';
                    window.addEventListener('hashchange', () => {
                        if (window.location.hash === '#about') this.activeNav = 'about';
                        else if (window.location.hash === '#contact') this.activeNav = 'contact';
                        else if (window.location.pathname === '/') this.activeNav = 'home';
                    });
                }
            }"
            class="fixed top-0 left-0 right-0 w-full z-50 transition-all duration-300">

        <!-- Top Accent Bar (Biru & Kuning Emas Sekolah) -->
        <div class="h-1 w-full bg-gradient-to-r from-blue-950 via-blue-700 to-amber-400"></div>

        <!-- Bar Navigasi Transparan Glass -->
        <nav :class="(isHome && !scrolled)
                ? 'bg-white/10 backdrop-blur-xl border-b border-white/15 text-white'
                : 'bg-white/65 backdrop-blur-xl border-b border-white/60 shadow-sm text-slate-800'"
             class="transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">

                    <!-- Brand & Logo Sekolah -->
                    <a href="{{ route('home') }}" @click="activeNav = 'home'" class="flex items-center gap-3.5 shrink-0 group">
                        <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes"
                             class="w-11 h-11 object-contain bg-white/90 rounded-xl p-1 shadow-sm group-hover:scale-105 transition-transform">
                        <div>
                            <span :class="(isHome && !scrolled) ? 'text-white' : 'text-blue-950'"
                                  class="block text-base sm:text-lg font-extrabold tracking-tight leading-none transition-colors">
                                Koperasi St. Agnes
                            </span>
                            <span :class="(isHome && !scrolled) ? 'text-amber-300' : 'text-amber-600'"
                                  class="block text-[11px] font-semibold tracking-wider uppercase mt-1 transition-colors">
                                SMPK Santa Agnes Surabaya
                            </span>
                        </div>
                    </a>

                    <!-- Navigasi Desktop -->
                    <div class="hidden md:flex items-center space-x-2 ml-8">
                        <a href="{{ route('home') }}"
                           @click="activeNav = 'home'"
                           :class="activeNav === 'home'
                                ? 'bg-blue-950 text-white shadow-sm border border-amber-400/50'
                                : ((isHome && !scrolled) ? 'text-white/90 hover:bg-blue-950/80 hover:text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white')"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition duration-200">
                            Home
                        </a>
                        <a href="{{ route('explore') }}"
                           @click="activeNav = 'explore'"
                           :class="activeNav === 'explore'
                                ? 'bg-blue-950 text-white shadow-sm border border-amber-400/50'
                                : ((isHome && !scrolled) ? 'text-white/90 hover:bg-blue-950/80 hover:text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white')"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition duration-200">
                            Katalog Barang
                        </a>
                        <a href="{{ route('home') }}#about"
                           @click="activeNav = 'about'"
                           :class="activeNav === 'about'
                                ? 'bg-blue-950 text-white shadow-sm border border-amber-400/50'
                                : ((isHome && !scrolled) ? 'text-white/90 hover:bg-blue-950/80 hover:text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white')"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition duration-200">
                            Tentang
                        </a>
                        <a href="{{ route('home') }}#contact"
                           @click="activeNav = 'contact'"
                           :class="activeNav === 'contact'
                                ? 'bg-blue-950 text-white shadow-sm border border-amber-400/50'
                                : ((isHome && !scrolled) ? 'text-white/90 hover:bg-blue-950/80 hover:text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white')"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition duration-200">
                            Kontak
                        </a>
                    </div>

                    <!-- Menu Kanan -->
                    <div class="hidden md:flex items-center space-x-3 ml-auto">
                        @auth
                            <a href="{{ route('cart.index') }}"
                               :class="(isHome && !scrolled) ? 'text-white hover:bg-white/15' : 'text-slate-700 hover:text-blue-950 hover:bg-white/80'"
                               class="relative p-2.5 rounded-xl border border-transparent hover:border-amber-300 transition"
                               title="Keranjang Belanja">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                @if(count(session('cart', [])) > 0)
                                    <span class="absolute -top-1 -right-1 bg-amber-400 text-blue-950 text-[10px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center shadow-sm border-2 border-white">
                                        {{ count(session('cart', [])) }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('history.index') }}"
                               :class="(isHome && !scrolled) ? 'text-white/90 hover:bg-blue-950/80 hover:text-white' : (request()->routeIs('history.index') ? 'bg-blue-950 text-white shadow-sm' : 'text-slate-700 hover:bg-blue-950 hover:text-white')"
                               class="px-3.5 py-2 rounded-xl text-sm font-semibold transition">
                                Riwayat
                            </a>

                            <div class="flex items-center gap-2.5 pl-3 border-l border-white/25">
                                @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                                    <a href="{{ route('admin.dashboard') }}"
                                       class="text-xs font-bold text-blue-950 bg-amber-400 hover:bg-amber-300 px-3.5 py-2 rounded-xl transition shadow-sm">
                                        Panel Admin
                                    </a>
                                @endif

                                <span :class="(isHome && !scrolled) ? 'bg-white/15 text-white border-white/25' : 'bg-white/80 text-blue-950 border-blue-200/70'"
                                      class="text-xs font-bold px-3.5 py-2 rounded-xl border backdrop-blur-md">
                                    {{ Auth::user()->name }}
                                </span>

                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit"
                                            :class="(isHome && !scrolled) ? 'text-amber-300 hover:bg-white/15' : 'text-rose-600 hover:bg-rose-50/80'"
                                            class="text-xs font-semibold px-3 py-2 rounded-xl transition">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                               :class="(isHome && !scrolled) ? 'text-white hover:bg-white/15' : 'text-blue-950 hover:bg-white/80'"
                               class="px-4 py-2 text-sm font-semibold rounded-xl transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}"
                               class="px-5 py-2.5 text-sm font-bold bg-amber-400 text-blue-950 hover:bg-amber-300 rounded-xl transition shadow-md">
                                Daftar Akun
                            </a>
                        @endauth
                    </div>

                    <!-- Tombol Mobile Menu -->
                    <div class="md:hidden flex items-center gap-2">
                        @auth
                            <a href="{{ route('cart.index') }}" :class="(isHome && !scrolled) ? 'text-white' : 'text-blue-950'" class="relative p-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                @if(count(session('cart', [])) > 0)
                                    <span class="absolute top-0 right-0 bg-amber-400 text-blue-950 text-[10px] font-extrabold w-4 h-4 rounded-full flex items-center justify-center">
                                        {{ count(session('cart', [])) }}
                                    </span>
                                @endif
                            </a>
                        @endauth
                        <button @click="open = ! open" :class="(isHome && !scrolled) ? 'text-white hover:bg-white/15' : 'text-blue-950 hover:bg-white/70'" class="p-2 rounded-xl focus:outline-none">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Dropdown Mobile (Glass) -->
            <div x-show="open" x-transition class="md:hidden bg-white/85 backdrop-blur-xl border-b border-white/60 shadow-xl text-slate-800">
                <div class="px-4 pt-3 pb-6 space-y-1.5">
                    <a href="{{ route('home') }}" @click="activeNav = 'home'; open = false"
                       :class="activeNav === 'home' ? 'bg-blue-950 text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white'"
                       class="block px-4 py-2.5 text-sm font-semibold rounded-xl transition">Home</a>
                    <a href="{{ route('explore') }}" @click="activeNav = 'explore'; open = false"
                       :class="activeNav === 'explore' ? 'bg-blue-950 text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white'"
                       class="block px-4 py-2.5 text-sm font-semibold rounded-xl transition">Katalog Barang</a>
                    <a href="{{ route('home') }}#about" @click="activeNav = 'about'; open = false"
                       :class="activeNav === 'about' ? 'bg-blue-950 text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white'"
                       class="block px-4 py-2.5 text-sm font-semibold rounded-xl transition">Tentang</a>
                    <a href="{{ route('home') }}#contact" @click="activeNav = 'contact'; open = false"
                       :class="activeNav === 'contact' ? 'bg-blue-950 text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white'"
                       class="block px-4 py-2.5 text-sm font-semibold rounded-xl transition">Kontak</a>

                    <div class="border-t border-slate-200/70 pt-3 mt-3 space-y-2">
                        @auth
                            <a href="{{ route('history.index') }}" class="block px-4 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('history.index') ? 'bg-blue-950 text-white' : 'text-slate-700 hover:bg-blue-950 hover:text-white' }}">Riwayat Belanja</a>
                            @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm font-bold text-blue-950 bg-amber-400 rounded-xl text-center">
                                    Panel Admin
                                </a>
                            @endif
                            <div class="px-4 py-2 text-xs font-bold text-blue-950 bg-blue-50/80 rounded-xl">
                                Akun: {{ Auth::user()->name }}
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-xl">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block px-4 py-2.5 text-sm font-semibold text-center text-blue-950 border border-blue-200 rounded-xl">Masuk</a>
                            <a href="{{ route('register') }}" class="block px-4 py-2.5 text-sm font-bold text-center bg-blue-950 text-white rounded-xl">Daftar Akun</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Konten Utama (Otomatis beri jarak atas di halaman selain Home) -->
    <main class="flex-grow w-full {{ request()->routeIs('home') ? '' : 'pt-24' }}">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Footer Resmi -->
    <footer class="bg-blue-950 text-slate-300 border-t-4 border-amber-400 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes" class="w-10 h-10 object-contain bg-white rounded-xl p-1">
                <div>
                    <p class="text-sm font-bold text-white">Koperasi Sekolah SMPK Santa Agnes</p>
                    <p class="text-xs text-slate-400">Jl. Mendut No. 7, Pacar Keling, Tambaksari, Surabaya</p>
                </div>
            </div>
            <p class="text-xs text-slate-400 text-center sm:text-right">
                &copy; {{ date('Y') }} SMPK Santa Agnes Surabaya. Sistem Digitalisasi Koperasi Sekolah.
            </p>
        </div>
    </footer>

</body>
</html>