<section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
    <header class="mb-5">
        <h2 class="text-base sm:text-lg font-extrabold text-blue-950">Informasi Akun</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Perbarui nama tampilan dan alamat email akun Anda.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                   class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
            @error('name')
                <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                   class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
            @error('email')
                <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 bg-blue-950 hover:bg-blue-900 text-white text-xs sm:text-sm font-extrabold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <span x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                      class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg">
                    Profil berhasil diperbarui.
                </span>
            @endif
        </div>
    </form>
</section>