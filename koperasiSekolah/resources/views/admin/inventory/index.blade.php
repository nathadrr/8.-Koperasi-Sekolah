<x-admin-layout>
    <div class="px-6 lg:px-8 pt-6 pb-10 space-y-6">

        <!-- Header & Search Bar -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-blue-950">Inventaris Produk</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola produk, harga, dan persediaan koperasi sekolah.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex items-center gap-2 m-0">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama produk..."
                           class="w-48 sm:w-64 px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 focus:outline-none transition">
                    <button type="submit"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.inventory.index') }}" class="text-xs font-semibold text-rose-600 hover:underline px-1">
                            Reset
                        </a>
                    @endif
                </form>

                <a href="{{ route('admin.inventory.create') }}"
                   class="px-5 py-2.5 bg-blue-950 hover:bg-blue-900 text-white text-xs font-bold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                    + Tambah Produk
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Inventaris Produk -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-6">Produk</th>
                            <th class="py-4 px-6">Kategori</th>
                            <th class="py-4 px-6">Harga</th>
                            <th class="py-4 px-6">Stok</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3.5">
                                        @if($product->image_url)
                                            <img src="{{ $product->image_url }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0 bg-slate-100">
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200/80 flex items-center justify-center text-slate-400 shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                            @if($product->description)
                                                <p class="text-xs text-slate-400 line-clamp-1 max-w-xs mt-0.5">{{ $product->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-900 rounded-lg text-xs font-bold">
                                        {{ $product->category->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-extrabold text-blue-950">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $product->stock > 5 ? 'bg-emerald-100 text-emerald-800' : ($product->stock > 0 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ $product->stock }} unit
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right space-x-3 whitespace-nowrap">
                                    <a href="{{ route('admin.inventory.edit', $product->id) }}"
                                       class="text-blue-900 hover:text-amber-600 font-bold text-xs transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.inventory.destroy', $product->id) }}" method="POST" class="inline-block m-0"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline font-bold text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-sm text-slate-500">
                                    Belum ada data produk. Klik <strong>+ Tambah Produk</strong> untuk menambahkan barang baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

    </div>
</x-admin-layout>