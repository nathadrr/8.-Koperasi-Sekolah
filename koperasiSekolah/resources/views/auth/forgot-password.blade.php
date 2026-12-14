<x-guest-layout>
    <div class="max-w-md mx-auto px-4 sm:px-6 py-10 sm:py-16">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-7 sm:p-8">

            <div class="text-center mb-6">
                <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes"
                     class="w-14 h-14 object-contain mx-auto mb-3 bg-slate-50 rounded-2xl p-2 border border-slate-200/70">
                <h1 class="text-xl sm:text-2xl font-extrabold text-blue-950">Lupa Kata Sandi?</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed">
                    Masukkan alamat email akun yang terdaftar. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-medium space-y-2">
                    <p>{{ session('status') }}</p>

                    {{-- Bantuan Otomatis Mode Lokal (MAIL_MAILER=log) --}}
                    @if (config('mail.default') === 'log' && file_exists(storage_path('logs/laravel.log')))
                        @php
                            $logContent = file_get_contents(storage_path('logs/laravel.log'));
                            preg_match_all('/https?:\/\/[^\s"\'<>]+\/reset-password\/[^\s"\'<>]+/', $logContent, $matches);
                            $resetLink = !empty($matches[0]) ? end($matches[0]) : null;
                        @endphp
                        @if ($resetLink)
                            <div class="pt-2 border-t border-emerald-200/80">
                                <p class="text-[11px] text-emerald-700 mb-2">Mode lokal terdeteksi (MAIL_MAILER=log). Klik tombol di bawah untuk langsung reset password:</p>
                                <a href="{{ $resetLink }}"
                                   class="inline-block w-full text-center py-2 px-3 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-extrabold rounded-xl transition">
                                    Buka Halaman Reset Password &rarr;
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="contoh: siswa@smpkstagnes.sch.id"
                           class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
                    @error('email')
                        <p class="text-xs text-rose-600 font-semibold mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-4 bg-blue-950 hover:bg-blue-900 text-white text-xs sm:text-sm font-extrabold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                    Kirim Tautan Reset Password
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-blue-950">
                    &larr; Kembali ke Halaman Masuk
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>