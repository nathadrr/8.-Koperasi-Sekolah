@php
    $isAdmin = in_array(auth()->user()->role, ['admin', 'super_admin']);
@endphp

@if($isAdmin)
    @extends('layouts.admin')

    @section('content')
        <div class="max-w-3xl mx-auto space-y-6">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-blue-950">Profil & Keamanan Akun</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Kelola informasi akun petugas koperasi dan perbarui kata sandi secara berkala.
                </p>
            </div>

            @include('profile.partials.update-profile-information-form')
            @include('profile.partials.update-password-form')
        </div>
    @endsection
@else
    <x-app-layout>
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-blue-950">Profil Saya</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Perbarui data diri dan kata sandi akun Anda.</p>
                </div>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    &larr; Kembali ke Katalog
                </a>
            </div>

            @include('profile.partials.update-profile-information-form')
            @include('profile.partials.update-password-form')
        </div>
    </x-app-layout>
@endif