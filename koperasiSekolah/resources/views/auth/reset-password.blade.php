<x-guest-layout>
    <div class="max-w-md mx-auto px-4 sm:px-6 py-10 sm:py-16">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-7 sm:p-8">

            <div class="text-center mb-6">
                <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes"
                     class="w-14 h-14 object-contain mx-auto mb-3 bg-slate-50 rounded-2xl p-2 border border-slate-200/70">
                <h1 class="text-xl sm:text-2xl font-extrabold text-blue-950">Buat Kata Sandi Baru</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Silakan masukkan kata sandi baru untuk akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Token Reset Password -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                           class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
                    @error('email')
                        <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Kata Sandi Baru</label>
                    <x-password-input id="password" name="password" required autocomplete="new-password"
                                      placeholder="Minimal 8 karakter"
                                      class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
                    </x-password-input>
                    @error('password')
                        <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <x-password-input id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                                      placeholder="Ulangi kata sandi baru"
                                      class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
                    </x-password-input>
                    @error('password_confirmation')
                        <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-4 bg-blue-950 hover:bg-blue-900 text-white text-xs sm:text-sm font-extrabold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                    Simpan Kata Sandi Baru
                </button>
            </form>

        </div>
    </div>
</x-guest-layout>