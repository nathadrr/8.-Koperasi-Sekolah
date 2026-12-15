<x-guest-layout>
    <div class="w-full">

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-slate-900 text-white border-b-4 border-amber-400">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-16 md:pt-36 md:pb-24">
                <div class="max-w-3xl text-center lg:text-left">
                    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                        Kebutuhan Sekolah Lengkap, <span class="text-amber-400">Cepat & Transparan.</span>
                    </h1>
                    <p class="text-blue-100/90 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0 mb-8">
                        Cek ketersediaan seragam, buku modul, alat tulis, dan atribut sekolah SMPK Santa Agnes Surabaya secara langsung sebelum berkunjung ke koperasi.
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
                    Lihat Semua Katalog
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categories as $category)
                @php
                    $catName = \Illuminate\Support\Str::lower($category->name);
                @endphp
                <a href="{{ route('explore', ['category' => $category->id]) }}"
                   class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-amber-400 shadow-sm hover:shadow-md transition text-center group">
                    <div class="w-12 h-12 bg-blue-50 text-blue-950 group-hover:bg-blue-950 group-hover:text-amber-400 rounded-2xl flex items-center justify-center mx-auto mb-3.5 transition">
                        @if(\Illuminate\Support\Str::contains($catName, ['seragam', 'baju', 'kemeja', 'batik', 'olahraga']))
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.5 4L10 6h4l3.5-2L21 7l-2.5 3.5L17 9.5V20H7V9.5l-1.5 1L3 7l3.5-3z"></path>
                            </svg>
                        @elseif(\Illuminate\Support\Str::contains($catName, ['buku', 'modul', 'lks', 'komik', 'novel']))
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        @elseif(\Illuminate\Support\Str::contains($catName, ['alat tulis', 'atk', 'pulpen', 'pensil', 'spidol', 'penggaris']))
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                            </svg>
                        @elseif(\Illuminate\Support\Str::contains($catName, ['atribut', 'dasi', 'topi', 'kaos kaki', 'badge', 'sabuk']))
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                        @elseif(\Illuminate\Support\Str::contains($catName, ['tas', 'ransel']))
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14l1 12H4L5 8zm4 0V6a3 3 0 016 0v2"></path>
                            </svg>
                        @else
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        @endif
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
                    Buka Semua Produk
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($featuredProducts as $product)
                <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-sm hover:shadow-lg hover:border-blue-200 transition flex flex-col h-full group">
                    <div class="w-full overflow-hidden rounded-xl bg-slate-100 mb-4 relative">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}"
                                 alt="{{ $product->name }}" class="h-44 sm:h-48 w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="h-44 sm:h-48 w-full bg-slate-50 border border-slate-200/60 flex flex-col items-center justify-center text-slate-300">
                                <svg class="w-10 h-10 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <span class="text-[11px] font-medium text-slate-400">Belum ada foto</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow flex flex-col justify-between">
                        <div>
                            <span class="inline-block text-[10px] font-bold text-blue-900 bg-blue-50 px-2.5 py-0.5 rounded-md uppercase tracking-wider mb-1.5">
                                {{ $product->category->name ?? 'Umum' }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-900 line-clamp-2 mb-2">{{ $product->name }}</h4>
                            <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ $product->description }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <span class="font-extrabold text-blue-950 text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="{{ route('products.show', $product->id) }}"
                                    class="text-xs font-bold text-blue-950 bg-amber-400/90 hover:bg-amber-400 px-3 py-1.5 rounded-lg transition">
                                        Lihat
                                </a>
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
                        <h4 class="font-bold text-blue-950 mb-2">Stok Akurat & Langsung</h4>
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
