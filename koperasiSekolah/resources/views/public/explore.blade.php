<x-guest-layout>
    @php
        $isAdmin = Auth::check() && in_array(Auth::user()->role, ['admin', 'super_admin']);
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

        <!-- Header Katalog -->
        <div class="bg-blue-950 rounded-3xl p-7 sm:p-10 text-white mb-8 border-b-4 border-amber-400 shadow-md">
            <span class="inline-block px-3 py-1 bg-amber-400/20 text-amber-300 font-bold text-[11px] rounded-full uppercase tracking-widest mb-2">
                Katalog Koperasi
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Jelajahi Perlengkapan Sekolah</h1>
            <p class="text-blue-200 text-sm mt-2 max-w-2xl">Klik produk untuk melihat detail lengkap, atau langsung masukkan ke keranjang belanja.</p>
        </div>

        @if(session('error'))
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-sm font-medium shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- Pencarian & Filter Kategori -->
        <form action="{{ route('explore') }}" method="GET" class="mb-8">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" placeholder="Cari seragam, buku modul, alat tulis..." value="{{ request('search') }}"
                           class="w-full pl-11 pr-4 py-3.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-900 shadow-sm">
                </div>
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <button type="submit" class="px-8 py-3.5 bg-blue-950 hover:bg-blue-900 text-white font-bold text-sm rounded-2xl transition shadow-sm border-b-2 border-amber-400">
                    Cari Produk
                </button>
            </div>

            <!-- Filter Pills Kategori -->
            <div class="mt-5 flex overflow-x-auto no-scrollbar pb-2 gap-2 snap-x">
                <a href="{{ route('explore', array_filter(['search' => request('search')])) }}"
                   class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition snap-start whitespace-nowrap border {{ request('category') == '' ? 'bg-blue-950 text-amber-400 border-blue-950 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-blue-900' }}">
                    Semua Kategori
                </a>

                @foreach($categories ?? [] as $category)
                <a href="{{ route('explore', array_filter(['category' => $category->id, 'search' => request('search')])) }}"
                   class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition snap-start whitespace-nowrap border {{ request('category') == $category->id ? 'bg-blue-950 text-amber-400 border-blue-950 shadow-sm' : 'bg-white text-slate-700 border-slate-200 hover:border-blue-900' }}">
                    {{ $category->name }}
                </a>
                @endforeach
            </div>
        </form>

        <!-- Grid Produk -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            @forelse ($products ?? [] as $product)
            <div class="group flex flex-col h-full bg-white rounded-2xl p-3.5 sm:p-4 transition-all duration-300 shadow-sm hover:shadow-xl border border-slate-200/80 hover:border-amber-400 relative">

                <!-- Gambar / Placeholder Kosong (Klik menuju Detail Produk) -->
                <a href="{{ route('products.show', $product->id) }}" class="block w-full overflow-hidden rounded-xl bg-slate-100 mb-3.5 relative">
                    @if($product->stock > 0 && $product->stock <= 5)
                        <span class="absolute top-2.5 left-2.5 z-10 bg-amber-400 text-blue-950 text-[10px] font-extrabold px-2.5 py-1 rounded-lg shadow">
                            Sisa {{ $product->stock }}
                        </span>
                    @elseif($product->stock == 0)
                        <span class="absolute top-2.5 left-2.5 z-10 bg-slate-700 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow">
                            Habis
                        </span>
                    @endif

                    @if($product->image_url)
                        <img src="{{ $product->image_url }}"
                             alt="{{ $product->name }}"
                             class="h-40 sm:h-52 w-full object-cover object-center group-hover:scale-105 transition-transform duration-500 {{ $product->stock == 0 ? 'grayscale opacity-60' : '' }}">
                    @else
                        <div class="h-40 sm:h-52 w-full bg-slate-50 border border-slate-200/60 flex flex-col items-center justify-center text-slate-300 {{ $product->stock == 0 ? 'opacity-60' : '' }}">
                            <svg class="w-9 h-9 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <span class="text-[11px] font-medium text-slate-400">Belum ada foto</span>
                        </div>
                    @endif
                </a>

                <!-- Detail -->
                <div class="flex-grow flex flex-col justify-between">
                    <div>
                        <span class="inline-block text-[10px] font-bold text-blue-900 bg-blue-50 px-2.5 py-0.5 rounded-md uppercase tracking-wider mb-1.5">
                            {{ $product->category->name ?? 'Umum' }}
                        </span>
                        <a href="{{ route('products.show', $product->id) }}" class="block">
                            <h3 class="text-sm font-bold text-slate-900 hover:text-blue-900 leading-snug line-clamp-2 mb-1.5">{{ $product->name }}</h3>
                        </a>
                        @if($product->description)
                            <p class="text-xs text-slate-500 line-clamp-2 mb-3 leading-relaxed">{{ $product->description }}</p>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-2.5 mt-auto">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-semibold">Harga</span>
                                <span class="text-sm sm:text-base font-extrabold text-blue-950">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('products.show', $product->id) }}"
                               class="text-[11px] font-bold text-slate-600 hover:text-blue-950 underline">
                                Detail
                            </a>
                        </div>

                        @if($isAdmin)
                            <div class="text-center py-1.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold">
                                Stok: {{ $product->stock }}
                            </div>
                        @elseif($product->stock > 0)
                            @auth
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="w-full py-2 rounded-xl bg-blue-950 text-white hover:bg-amber-400 hover:text-blue-950 transition font-extrabold text-xs shadow-sm">
                                        + Keranjang
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block w-full py-2 text-center rounded-xl bg-blue-950 text-white hover:bg-amber-400 hover:text-blue-950 transition font-extrabold text-xs shadow-sm">
                                    + Keranjang
                                </a>
                            @endauth
                        @else
                            <div class="text-center py-1.5 rounded-xl bg-slate-100 text-slate-400 text-xs font-semibold">
                                Stok Habis
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200">
                <h3 class="text-base font-bold text-slate-900">Tidak ada produk ditemukan</h3>
                <p class="text-sm text-slate-500 mt-1">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
            </div>
            @endforelse
        </div>

        @if(isset($products) && $products->hasPages())
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif

    </div>
</x-guest-layout>