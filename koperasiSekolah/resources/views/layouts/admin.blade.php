<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Koperasi SMPK St. Agnes')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="m-0 p-0 bg-slate-50 flex h-screen overflow-hidden text-slate-800">

    <!-- Sidebar Navy Blue -->
    <aside class="w-56 bg-blue-950 text-white flex flex-col shrink-0 border-r border-blue-900">
        <!-- Brand Header -->
        <div class="flex items-center gap-2.5 px-4 py-4 border-b border-blue-900/80">
            <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo Sekolah" class="w-9 h-9 object-contain bg-white rounded-xl p-1 shadow shrink-0">
            <div class="min-w-0">
                <span class="block text-xs font-extrabold text-white truncate">Koperasi St. Agnes</span>
                <span class="inline-block mt-1 px-2 py-0.5 text-[9px] font-extrabold rounded uppercase tracking-wider {{ Auth::user()->role === 'super_admin' ? 'bg-amber-400 text-blue-950' : 'bg-blue-800 text-blue-200' }}">
                    {{ Auth::user()->role === 'super_admin' ? 'Super Admin' : 'Admin Koperasi' }}
                </span>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-[13px] font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400 text-blue-950 shadow-sm' : 'text-blue-100 hover:bg-blue-900/70' }}">
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.inventory.index') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-[13px] font-bold transition {{ request()->routeIs('admin.inventory.*') ? 'bg-amber-400 text-blue-950 shadow-sm' : 'text-blue-100 hover:bg-blue-900/70' }}">
                <span>Data Produk</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-[13px] font-bold transition {{ request()->routeIs('admin.categories.*') ? 'bg-amber-400 text-blue-950 shadow-sm' : 'text-blue-100 hover:bg-blue-900/70' }}">
                <span>Kelola Kategori</span>
            </a>

            <a href="{{ route('admin.reports') }}"
               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-[13px] font-bold transition {{ request()->routeIs('admin.reports') ? 'bg-amber-400 text-blue-950 shadow-sm' : 'text-blue-100 hover:bg-blue-900/70' }}">
                <span>Data Transaksi</span>
            </a>

            @if(Auth::user()->role === 'super_admin')
                <div class="pt-3 mt-3 border-t border-blue-900/80">
                    <p class="px-3.5 text-[9px] font-extrabold uppercase tracking-widest text-amber-400/80 mb-1.5">Otoritas Super Admin</p>
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-[13px] font-bold transition {{ request()->routeIs('admin.users.*') ? 'bg-amber-400 text-blue-950 shadow-sm' : 'text-blue-100 hover:bg-blue-900/70' }}">
                        <span>Kelola Akun Admin</span>
                    </a>
                </div>
            @endif
        </nav>

        <!-- Footer Profil & Logout -->
        <div class="p-3 border-t border-blue-900/80 bg-blue-950/60 space-y-1.5">
            <a href="{{ route('explore') }}" class="block w-full text-center px-3 py-2 text-xs font-semibold text-blue-200 hover:text-white bg-blue-900/60 hover:bg-blue-800 rounded-xl transition">
                Lihat Halaman Katalog
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full px-3 py-2 text-xs font-bold text-rose-300 hover:text-white hover:bg-rose-600/80 rounded-xl transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col h-screen overflow-y-auto bg-slate-50">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

</body>
</html>