<x-admin-layout>
    <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 shrink-0">
        <div>
            <h1 class="text-xl font-extrabold text-blue-950">Manajemen Akun Pengelola</h1>
            <p class="text-xs text-slate-500">Tambah atau kelola akun Admin Koperasi secara terpisah dari registrasi siswa.</p>
        </div>
        <span class="px-3.5 py-1.5 bg-amber-100 text-blue-950 text-xs font-extrabold rounded-xl border border-amber-300">
            Super Admin Access
        </span>
    </header>

    <div class="p-8 max-w-6xl">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Form Tambah Admin Baru -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit">
                <h2 class="text-base font-extrabold text-blue-950 mb-1">Tambah Pengelola Baru</h2>
                <p class="text-xs text-slate-500 mb-5">Akun yang dibuat di sini dapat langsung mengakses Panel Admin.</p>

                <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Nama petugas koperasi"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-900 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Login</label>
                        <input type="email" name="email" required placeholder="admin2@stagnes.sch.id"
                               class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-900 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tingkat Akses (Role)</label>
                        <select name="role" required class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:ring-2 focus:ring-blue-900 outline-none font-semibold">
                            <option value="admin" selected>Admin Koperasi (Operator)</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kata Sandi</label>
                        <x-password-input id="new-admin-password" name="password" required placeholder="Minimal 8 karakter"
                                          autocomplete="new-password"
                                          class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-900 outline-none">
                        </x-password-input>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Konfirmasi Kata Sandi</label>
                        <x-password-input id="new-admin-password-confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi"
                                          autocomplete="new-password"
                                          class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-900 outline-none">
                        </x-password-input>
                    </div>

                    <button type="submit" class="w-full py-3 bg-blue-950 hover:bg-blue-900 text-white font-bold text-sm rounded-xl transition shadow-sm border-b-2 border-amber-400">
                        + Tambah Akun Admin
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Admin -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-6">Nama & Email</th>
                            <th class="py-4 px-6">Role</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @foreach($admins as $admin)
                        <tr x-data="{ editing: false }" class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6">
                                <div x-show="!editing">
                                    <p class="font-bold text-slate-900">{{ $admin->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $admin->email }}</p>
                                </div>
                                <form x-show="editing" action="{{ route('admin.users.update', $admin->id) }}" method="POST" class="space-y-2" style="display: none;">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $admin->name }}" required class="w-full px-3 py-1.5 text-xs border rounded-lg">
                                    <input type="email" name="email" value="{{ $admin->email }}" required class="w-full px-3 py-1.5 text-xs border rounded-lg">
                                    <select name="role" class="w-full px-3 py-1.5 text-xs border rounded-lg bg-white">
                                        <option value="admin" {{ $admin->role === 'admin' ? 'selected' : '' }}>Admin Koperasi</option>
                                        <option value="super_admin" {{ $admin->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                    </select>
                                    <x-password-input id="admin-password-{{ $admin->id }}" name="password" placeholder="Password baru (opsional)"
                                                      autocomplete="new-password" class="w-full px-3 py-1.5 text-xs border rounded-lg">
                                    </x-password-input>
                                    <x-password-input id="admin-password-confirmation-{{ $admin->id }}" name="password_confirmation" placeholder="Konfirmasi password baru"
                                                      autocomplete="new-password" class="w-full px-3 py-1.5 text-xs border rounded-lg">
                                    </x-password-input>
                                    <div class="flex gap-2 pt-1">
                                        <button type="submit" class="px-3 py-1 bg-blue-950 text-white text-xs font-bold rounded-lg">Simpan</button>
                                        <button type="button" @click="editing = false" class="px-3 py-1 bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg">Batal</button>
                                    </div>
                                </form>
                            </td>
                            <td class="py-4 px-6">
                                @if($admin->role === 'super_admin')
                                    <span class="px-3 py-1 bg-amber-100 text-blue-950 border border-amber-300 rounded-full text-xs font-extrabold">
                                        Super Admin
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-blue-50 text-blue-900 border border-blue-200 rounded-full text-xs font-bold">
                                        Admin Koperasi
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right space-x-3">
                                <button type="button" @click="editing = !editing" class="text-blue-900 hover:text-amber-600 font-bold text-xs">
                                    Edit
                                </button>
                                @if($admin->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $admin->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus akun pengelola ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline font-bold text-xs">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $admins->links() }}
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>