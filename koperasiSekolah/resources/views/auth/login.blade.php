<x-guest-layout>
    <div class="min-h-[calc(100vh-10rem)] flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">

            <!-- Header Biru Navy dengan Aksen Emas -->
            <div class="bg-blue-950 px-8 py-7 text-center border-b-4 border-amber-400">
                <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes" class="w-14 h-14 object-contain mx-auto mb-3 bg-white rounded-2xl p-1.5 shadow">
                <h2 class="text-xl font-extrabold text-white tracking-tight">Masuk ke Akun</h2>
                <p class="text-xs text-blue-200 mt-1">Koperasi Sekolah SMPK Santa Agnes Surabaya</p>
            </div>

            <div class="p-8">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 focus:border-blue-900 focus:outline-none transition"
                               placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                        <x-password-input id="password" name="password" required autocomplete="current-password"
                                          placeholder="Masukkan kata sandi"
                                          class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 focus:border-blue-900 focus:outline-none transition">
                        </x-password-input>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-blue-950 focus:ring-blue-900">
                            <span class="ms-2 text-slate-600 font-medium">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-semibold text-blue-900 hover:text-amber-600">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                                class="w-full py-3.5 bg-blue-950 hover:bg-blue-900 text-white text-sm font-bold rounded-xl transition shadow-md border-b-2 border-amber-400">
                            Masuk
                        </button>
                    </div>

                    <div class="text-center pt-4 border-t border-slate-100">
                        <p class="text-xs text-slate-500">
                            Belum memiliki akun siswa/orang tua?
                            <a href="{{ route('register') }}" class="font-bold text-blue-900 hover:text-amber-600 underline">Daftar di sini</a>
                        </p>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>