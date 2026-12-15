<x-guest-layout :navigation="false">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
        <a href="{{ route('home') }}"
           class="inline-flex items-center rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-200 hover:text-blue-950">
            Kembali ke halaman utama
        </a>
        <h1 class="text-xl sm:text-2xl font-extrabold text-blue-950">Profil Saya</h1>

        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')
    </div>
</x-guest-layout>
