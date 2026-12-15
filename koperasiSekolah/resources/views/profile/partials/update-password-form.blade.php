<section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
    <header class="mb-5">
        <h2 class="text-base sm:text-lg font-extrabold text-blue-950">Ubah Kata Sandi</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Gunakan kombinasi minimal 8 karakter agar akun tetap aman.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Kata Sandi Saat Ini</label>
            <x-password-input id="update_password_current_password" name="current_password" autocomplete="current-password"
                              class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
            </x-password-input>
            @error('current_password', 'updatePassword')
                <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Kata Sandi Baru</label>
            <x-password-input id="update_password_password" name="password" autocomplete="new-password"
                              class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
            </x-password-input>
            @error('password', 'updatePassword')
                <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Konfirmasi Kata Sandi Baru</label>
            <x-password-input id="update_password_password_confirmation" name="password_confirmation" autocomplete="new-password"
                              class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
            </x-password-input>
            @error('password_confirmation', 'updatePassword')
                <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2.5 bg-blue-950 hover:bg-blue-900 text-white text-xs sm:text-sm font-extrabold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                Perbarui Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <span x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                      class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg">
                    Kata sandi berhasil diubah.
                </span>
            @endif
        </div>
    </form>
</section>