<x-guest-layout>
    @php
        $isAdmin = Auth::check() && in_array(Auth::user()->role, ['admin', 'super_admin']);
    @endphp

    <div class="w-full">

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-slate-900 text-white border-b-4 border-amber-400">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-16 md:pt-36 md:pb-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <div class="lg:col-span-7 text-center lg:text-left">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-amber-400/15 text-amber-300 border border-amber-400/30 font-bold text-xs rounded-full uppercase tracking-widest mb-6">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        Koperasi Resmi SMPK Santa Agnes
                    </span>
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                        Kebutuhan Sekolah Lengkap, <span class="text-amber-400">Cepat & Transparan.</span>
                    </h1>
                    <p class="text-blue-100/90 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0 mb-8">
                        Cek ketersediaan seragam, buku modul, alat tulis, dan atribut sekolah SMPK Santa Agnes Surabaya secara real-time sebelum berkunjung ke koperasi.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <a href="{{ route('explore') }}" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-amber-400 hover:bg-amber-300 text-blue-950 font-extrabold text-sm transition shadow-lg text-center">
                            Jelajahi Katalog Barang
                        </a>
                        <a href="#about" class="w-full sm:w-auto px-8 py-4 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold text-sm transition text-center">
                            Tentang Koperasi
                        </a>
                    </div>
                </div>

                <!-- Kartu Info Cepat di Hero -->
                <div class="lg:col-span-5">
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-7 shadow-2xl">
                        <div class="flex items-center gap-4 pb-6 border-b border-white/15">
                            <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes" class="w-16 h-16 object-contain bg-white rounded-2xl p-2 shadow">
                            <div>
                                <h2 class="font-extrabold text-lg text-white">Layanan Digital Siswa</h2>
                                <p class="text-xs text-amber-300 font-medium">Terintegrasi Stok & Pemesanan</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 pt-6">
                            <div class="bg-blue-950/60 p-4 rounded-2xl border border-white/10">
                                <p class="text-2xl font-extrabold text-amber-400">{{ $categories->count() }}+</p>
                                <p class="text-xs text-blue-100 mt-1">Kategori Perlengkapan</p>
                            </div>
                            <div class="bg-blue-950/60 p-4 rounded-2xl border border-white/10">
                                <p class="text-2xl font-extrabold text-amber-400">Real-Time</p>
                                <p class="text-xs text-blue-100 mt-1">Pemantauan Stok Barang</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Kategori Produk -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2">
                <div>
                    <span class="text-xs font-extrabold text-amber-600 uppercase tracking-widest">Etalase Sekolah</span>
                    <h3 class="text-2xl font-extrabold text-blue-950 mt-1">Kategori Utama</h3>
                </div>
                <a href="{{ route('explore') }}" class="text-sm font-bold text-blue-900 hover:text-amber-600 transition">
                    Lihat Semua Katalog &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categories as $category)
                <a href="{{ route('explore', ['category' => $category->id]) }}"
                   class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-amber-400 shadow-sm hover:shadow-md transition text-center group">
                    <div class="w-12 h-12 bg-blue-50 text-blue-950 group-hover:bg-blue-950 group-hover:text-amber-400 rounded-2xl flex items-center justify-center mx-auto mb-3.5 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm mb-1">{{ $category->name }}</h4>
                    <p class="text-xs font-medium text-slate-500">{{ $category->products_count }} Item</p>
                </a>
                @endforeach
            </div>
        </section>

        <!-- Produk Unggulan -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-2">
                <div>
                    <span class="text-xs font-extrabold text-amber-600 uppercase tracking-widest">Rekomendasi</span>
                    <h3 class="text-2xl font-extrabold text-blue-950 mt-1">Produk Terbaru</h3>
                </div>
                <a href="{{ route('explore') }}" class="text-sm font-bold text-blue-900 hover:text-amber-600 transition">
                    Buka Semua Produk &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach($featuredProducts as $product)
                <div class="bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-200/80 shadow-sm hover:shadow-lg hover:border-amber-400 transition flex flex-col h-full group">
                    <a href="{{ route('products.show', $product->id) }}" class="block w-full overflow-hidden rounded-xl bg-slate-100 mb-3.5 relative">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}"
                                 alt="{{ $product->name }}" class="h-40 sm:h-48 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="h-40 sm:h-48 w-full bg-slate-50 border border-slate-200/60 flex flex-col items-center justify-center text-slate-300">
                                <svg class="w-9 h-9 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <span class="text-[11px] font-medium text-slate-400">Belum ada foto</span>
                            </div>
                        @endif
                    </a>
                    <div class="flex-grow flex flex-col justify-between">
                        <div>
                            <span class="inline-block text-[10px] font-bold text-blue-900 bg-blue-50 px-2.5 py-0.5 rounded-md uppercase tracking-wider mb-1.5">
                                {{ $product->category->name ?? 'Umum' }}
                            </span>
                            <a href="{{ route('products.show', $product->id) }}" class="block">
                                <h4 class="text-sm font-bold text-slate-900 hover:text-blue-900 line-clamp-2 mb-2">{{ $product->name }}</h4>
                            </a>
                        </div>
                        <div class="pt-3 border-t border-slate-100 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-blue-950 text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="{{ route('products.show', $product->id) }}"
                                   class="text-[11px] font-bold text-slate-600 hover:text-blue-950 underline">
                                    Detail
                                </a>
                            </div>

                            @if(!$isAdmin && $product->stock > 0)
                                @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit"
                                                class="w-full py-2 rounded-xl bg-blue-950 hover:bg-amber-400 text-white hover:text-blue-950 text-xs font-extrabold transition shadow-sm">
                                            + Keranjang
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="block w-full py-2 text-center rounded-xl bg-blue-950 hover:bg-amber-400 text-white hover:text-blue-950 text-xs font-extrabold transition shadow-sm">
                                        + Keranjang
                                    </a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Tentang Koperasi -->
        <section id="about" class="bg-white border-y border-slate-200/80 py-16 mt-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <span class="text-xs font-extrabold text-amber-600 uppercase tracking-widest">Profil Koperasi</span>
                    <h3 class="text-3xl font-extrabold text-blue-950 mt-2 mb-4">Tentang Koperasi SMPK Santa Agnes</h3>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        Koperasi sekolah hadir untuk memfasilitasi kebutuhan perlengkapan akademik maupun operasional peserta didik secara tertib, akurat, dan transparan bagi seluruh warga sekolah.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/70">
                        <div class="w-10 h-10 rounded-xl bg-blue-950 text-amber-400 font-bold flex items-center justify-center mb-4">01</div>
                        <h4 class="font-bold text-blue-950 mb-2">Stok Akurat & Real-Time</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">Orang tua dan siswa dapat mengecek ketersediaan ukuran seragam maupun buku pelajaran sebelum melakukan pemesanan.</p>
                    </div>
                    <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/70">
                        <div class="w-10 h-10 rounded-xl bg-blue-950 text-amber-400 font-bold flex items-center justify-center mb-4">02</div>
                        <h4 class="font-bold text-blue-950 mb-2">Harga Resmi & Transparan</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">Seluruh daftar harga barang tercantum jelas dan sesuai dengan ketetapan resmi koperasi sekolah.</p>
                    </div>
                    <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/70">
                        <div class="w-10 h-10 rounded-xl bg-blue-950 text-amber-400 font-bold flex items-center justify-center mb-4">03</div>
                        <h4 class="font-bold text-blue-950 mb-2">Pemesanan Praktis</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">Pesan perlengkapan sekolah dari rumah, pantau riwayat transaksi, dan ambil pesanan dengan kode transaksi.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kontak Sekolah -->
        <section id="contact" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="bg-blue-950 rounded-3xl p-8 sm:p-12 text-white border-b-4 border-amber-400 shadow-xl">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <span class="text-xs font-bold text-amber-400 uppercase tracking-widest">Informasi & Layanan</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mt-2">Hubungi Koperasi Sekolah</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white/10 p-6 rounded-2xl border border-white/15">
                        <h4 class="font-bold text-amber-400 text-sm mb-1">Alamat Sekolah</h4>
                        <p class="text-xs sm:text-sm text-blue-100 leading-relaxed">
                            SMPK Santa Agnes Surabaya<br>
                            Jl. Mendut No. 7, Pacar Keling, Kec. Tambaksari, Kota Surabaya, Jawa Timur 60131
                        </p>
                    </div>
                    <div class="bg-white/10 p-6 rounded-2xl border border-white/15">
                        <h4 class="font-bold text-amber-400 text-sm mb-1">Jam Operasional Koperasi</h4>
                        <p class="text-xs sm:text-sm text-blue-100 leading-relaxed">
                            Senin – Jumat: 07.00 – 14.00 WIB<br>
                            Sabtu, Minggu & Hari Libur Nasional: Tutup
                        </p>
                    </div>
                </div>
            </div>
        </section>

    </div>
</x-guest-layout>