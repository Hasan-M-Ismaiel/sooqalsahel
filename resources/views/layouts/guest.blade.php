@php
    $locale = app()->getLocale();
    $logo = file_exists(public_path("images/logo-full-{$locale}.png"))
        ? "images/logo-full-{$locale}.png"
        : 'images/logo-full-ar.png';
@endphp

<x-site-layout>
    <div class="mx-auto w-full max-w-md px-4 py-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <img src="{{ asset($logo) }}" alt="{{ __('سوق الساحل') }}" class="mx-auto mb-6 h-20 w-auto sm:h-24">
            {{ $slot }}
        </div>
    </div>
</x-site-layout>