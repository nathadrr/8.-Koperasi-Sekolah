<x-guest-layout>
    <div class="min-h-[calc(100vh-10rem)] flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
            
            <!-- Header Biru Navy dengan Aksen Emas -->
            <div class="bg-blue-950 px-8 py-7 text-center border-b-4 border-amber-400">
                <img src="{{ asset('images/Logo_Sekolah.png') }}" alt="Logo SMPK St. Agnes" class="w-14 h-14 object-contain mx-auto mb-3 bg-white rounded-2xl p-1.5 shadow">
                <h2 class="text-xl font-extrabold text-white tracking-tight">Daftar Akun Pengguna</h2>
                <p class="text-xs text-blue-200 mt-1">Khusus Siswa & Orang Tua SMPK Santa Agnes</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="p-8 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap Siswa / Orang Tua</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 focus:border-blue-900 focus:outline-none transition"
                           placeholder="Maria Clara">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 focus:border-blue-900 focus:outline-none transition"
                           placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <x-password-input id="password" name="password" required autocomplete="new-password"
                                      placeholder="Minimal 8 karakter"
                                      class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 focus:border-blue-900 focus:outline-none transition">
                    </x-password-input>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Konfirmasi Kata Sandi</label>
                    <x-password-input id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                                      placeholder="Ulangi kata sandi"
                                      class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 focus:border-blue-900 focus:outline-none transition">
                    </x-password-input>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-3.5 bg-blue-950 hover:bg-blue-900 text-white text-sm font-bold rounded-xl transition shadow-md border-b-2 border-amber-400">
                        Buat Akun Sekarang
                    </button>
                </div>

                <div class="text-center pt-4 border-t border-slate-100">
                    <p class="text-xs text-slate-500">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="font-bold text-blue-900 hover:text-amber-600 underline">Masuk di sini</a>
                    </p>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>