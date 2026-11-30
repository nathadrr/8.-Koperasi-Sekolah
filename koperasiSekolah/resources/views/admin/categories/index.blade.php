<x-admin-layout>
    <div class="px-6 lg:px-8 pt-6 pb-10 space-y-6">

        <!-- Header -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-blue-950">Kelola Kategori Produk</h1>
                <p class="text-sm text-slate-500 mt-1">Atur pengelompokan barang koperasi ({{ $categories->total() }} kategori terdaftar).</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Form Tambah Kategori -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm h-fit">
                <h2 class="text-base font-extrabold text-blue-950 mb-1">Tambah Kategori Baru</h2>
                <p class="text-xs text-slate-500 mb-5">Kategori baru akan langsung tampil di filter katalog siswa.</p>

                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Kategori</label>
                        <input type="text" name="name" required placeholder="Contoh: Seragam & Atribut"
                               class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none transition">
                    </div>

                    <button type="submit"
                            class="w-full py-3 bg-blue-950 hover:bg-blue-900 text-white text-xs font-bold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                        + Simpan Kategori
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Kategori -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                                <th class="py-4 px-6">Nama Kategori</th>
                                <th class="py-4 px-6">Jumlah Produk</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @if($categories->count() > 0)
                                @foreach($categories as $category)
                                    <tr x-data="{ editing: false }" class="hover:bg-slate-50/70 transition">
                                        <td class="py-4 px-6">
                                            <span x-show="!editing" class="font-bold text-slate-900">{{ $category->name }}</span>
                                            <form x-show="editing" action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="flex items-center gap-2 m-0" style="display: none;">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="name" value="{{ $category->name }}" required
                                                       class="px-3 py-1.5 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-900 outline-none">
                                                <button type="submit" class="px-3 py-1.5 bg-blue-950 text-white text-xs font-bold rounded-lg">Simpan</button>
                                                <button type="button" @click="editing = false" class="px-3 py-1.5 bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg">Batal</button>
                                            </form>
                                        </td>
                                        <td class="py-4 px-6">
                                            <span class="px-3 py-1 bg-blue-50 text-blue-900 rounded-full text-xs font-bold">
                                                {{ $category->products_count }} item
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right space-x-3 whitespace-nowrap">
                                            <button type="button" @click="editing = !editing" class="text-blue-900 hover:text-amber-600 font-bold text-xs">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block m-0"
                                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:underline font-bold text-xs">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="py-12 text-center text-sm text-slate-500">
                                        Belum ada kategori produk.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if($categories->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>

        </div>

    </div>
</x-admin-layout>