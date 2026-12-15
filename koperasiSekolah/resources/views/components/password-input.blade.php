@props([
    'id',
    'name',
    'autocomplete' => 'current-password',
    'placeholder' => null,
    'required' => false,
])

<div x-data="{ visible: false }" class="relative">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="password"
        x-bind:type="visible ? 'text' : 'password'"
        autocomplete="{{ $autocomplete }}"
        @if($required) required @endif
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        {{ $attributes->merge(['class' => 'pr-12']) }}
    >
    <button
        type="button"
        x-on:click="visible = !visible"
        x-bind:aria-label="visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
        x-bind:aria-pressed="visible.toString()"
        aria-controls="{{ $id }}"
        class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-500 hover:text-blue-950 focus:outline-none focus:ring-2 focus:ring-blue-900 rounded-r-xl"
    >
        <svg x-show="!visible" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z"></path>
            <circle cx="12" cy="12" r="2.5" stroke-width="2"></circle>
        </svg>
        <svg x-show="visible" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.4A10.7 10.7 0 0112 5.25c6 0 9.75 6.75 9.75 6.75a16.2 16.2 0 01-3.1 3.9M6.2 6.2C3.7 7.8 2.25 12 2.25 12s3.75 6.75 9.75 6.75c1.4 0 2.6-.3 3.7-.8"></path>
        </svg>
    </button>
</div>
