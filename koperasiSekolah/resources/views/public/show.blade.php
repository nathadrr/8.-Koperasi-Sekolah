<x-guest-layout>
    @php
        $isAdmin = Auth::check() && in_array(Auth::user()->role, ['admin', 'super_admin']);
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-blue-950">Beranda</a>
            <span>/</span>
            <a href="{{ route('explore') }}" class="hover:text-blue-950">Katalog Barang</a>
            <span>/</span>
            <span class="text-blue-950 font-bold truncate">{{ $product->name }}</span>
        </nav>

        <!-- Kartu Detail Produk -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12">

            <!-- Kolom Gambar -->
            <div class="md:col-span-5 bg-slate-50 p-6 sm:p-8 flex items-center justify-center border-b md:border-b-0 md:border-r border-slate-100">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         class="w-full max-h-96 object-cover rounded-2xl shadow-sm">
                @else
                    <div class="w-full h-72 sm:h-80 rounded-2xl bg-white border border-slate-200/70 flex flex-col items-center justify-center text-slate-300">
                        <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span class="text-xs font-semibold text-slate-400">Belum ada foto produk</span>
                    </div>
                @endif
            </div>

            <!-- Kolom Informasi & Aksi -->
            <div class="md:col-span-7 p-6 sm:p-10 flex flex-col justify-between space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-blue-50 text-blue-950 text-xs font-extrabold rounded-lg uppercase tracking-wider">
                            {{ $product->category->name ?? 'Umum' }}
                        </span>
                        @if($product->stock > 5)
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-lg">
                                Tersedia ({{ $product->stock }} unit)
                            </span>
                        @elseif($product->stock > 0)
                            <span class="px-3 py-1 bg-amber-100 text-amber-900 text-xs font-bold rounded-lg">
                                Stok Terbatas (Sisa {{ $product->stock }} unit)
                            </span>
                        @else
                            <span class="px-3 py-1 bg-rose-100 text-rose-800 text-xs font-bold rounded-lg">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950 leading-tight">
                        {{ $product->name }}
                    </h1>

                    <p class="mt-4 text-3xl font-extrabold text-amber-600">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Produk</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $product->description ?: 'Perlengkapan resmi Koperasi SMPK Santa Agnes Surabaya dengan kualitas terjamin.' }}
                        </p>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-6 border-t border-slate-100">
                    @if($isAdmin)
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('admin.inventory.edit', $product->id) }}"
                               class="px-6 py-3.5 bg-blue-950 hover:bg-blue-900 text-white text-xs font-bold rounded-xl transition border-b-2 border-amber-400">
                                Edit Produk di Panel Admin
                            </a>
                            <a href="{{ route('explore') }}"
                               class="px-5 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                                &larr; Kembali ke Katalog
                            </a>
                        </div>
                    @elseif($product->stock > 0)
                        @auth
                            <form action="{{ route('cart.add', $product->id) }}" method="POST"
                                  x-data="{ qty: 1, max: {{ $product->stock }} }"
                                  class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 m-0">
                                @csrf
                                <div class="inline-flex items-center justify-between border border-slate-200 rounded-xl bg-slate-50 px-2 py-1.5 sm:w-36">
                                    <button type="button" @click="if(qty > 1) qty--"
                                            class="w-8 h-8 rounded-lg bg-white border border-slate-200 font-bold text-slate-700 hover:bg-slate-100">-</button>
                                    <input type="number" name="quantity" x-model="qty" min="1" :max="max" readonly
                                           class="w-12 text-center bg-transparent border-0 text-sm font-extrabold text-blue-950 focus:ring-0">
                                    <button type="button" @click="if(qty < max) qty++"
                                            class="w-8 h-8 rounded-lg bg-white border border-slate-200 font-bold text-slate-700 hover:bg-slate-100">+</button>
                                </div>

                                <button type="submit"
                                        class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-blue-950 hover:bg-amber-400 text-white hover:text-blue-950 text-sm font-extrabold rounded-xl transition shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-8 py-3.5 bg-blue-950 hover:bg-amber-400 text-white hover:text-blue-950 text-sm font-extrabold rounded-xl transition shadow-sm">
                                Masuk untuk Membeli
                            </a>
                        @endauth
                    @else
                        <button disabled class="w-full sm:w-auto px-8 py-3.5 bg-slate-200 text-slate-500 text-sm font-bold rounded-xl cursor-not-allowed">
                            Stok Sedang Habis
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Produk Terkait -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-lg font-extrabold text-blue-950 mb-5">Produk Serupa Lainnya</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($relatedProducts as $item)
                        <a href="{{ route('products.show', $item->id) }}"
                           class="bg-white rounded-2xl p-4 border border-slate-200/80 hover:border-amber-400 shadow-sm transition flex flex-col">
                            <div class="h-36 rounded-xl bg-slate-50 mb-3 overflow-hidden flex items-center justify-center">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                @endif
                            </div>
                            <h3 class="text-xs font-bold text-slate-900 line-clamp-2 mb-1">{{ $item->name }}</h3>
                            <span class="mt-auto text-xs font-extrabold text-blue-950">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-guest-layout>