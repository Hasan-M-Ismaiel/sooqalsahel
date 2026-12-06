@props(['title' => null])
@php
$locale = app()->getLocale();
$other = $locale === 'ar' ? 'en' : 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' - ' : '' }}{{ __('سوق الساحل') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F7F8] text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-[76px] max-w-[1200px] items-center justify-between gap-3 px-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="{{ __('سوق الساحل') }}">
                <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-10 w-auto">
                <span class="hidden text-[22px] font-bold text-[#003935] sm:inline">{{ __('سوق الساحل') }}</span>
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                <a href="{{ route('dashboard') }}" class="inline-flex h-[42px] items-center rounded-lg border border-slate-200 px-3 text-sm font-semibold hover:bg-slate-50 sm:px-5">{{ __('حسابي') }}</a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="h-[42px] rounded-lg border border-slate-200 px-5 text-sm font-semibold hover:bg-slate-50">{{ __('تسجيل الخروج') }}</button>
                </form>
                @else
                <a href="{{ route('login') }}" class="inline-flex h-[42px] items-center rounded-lg border border-slate-200 px-3 text-sm font-semibold hover:bg-slate-50 sm:px-5">{{ __('تسجيل الدخول') }}</a>
                <a href="{{ route('register') }}" class="hidden h-[42px] items-center rounded-lg border border-teal-700 px-5 text-sm font-semibold text-teal-700 hover:bg-teal-50 sm:inline-flex">{{ __('إنشاء حساب') }}</a>
                @endauth

                <a href="{{ route('lang.switch', $other) }}" hreflang="{{ $other }}"
                    class="inline-flex h-[42px] items-center rounded-lg border border-slate-200 px-3 text-sm font-semibold hover:bg-slate-50">{{ $other === 'en' ? 'EN' : 'عربي' }}</a>

                <a href="{{ route('account.new') }}" class="inline-flex h-[42px] items-center rounded-lg bg-teal-700 px-3 text-sm font-semibold text-white hover:bg-teal-800 sm:px-5">+ {{ __('أضف إعلانك') }}</a>
            </div>
        </div>
    </header>

    <main>{{ $slot }}</main>

    <footer class="mt-8 bg-teal-800 text-sm text-white">
        <div class="mx-auto flex max-w-[1200px] flex-col items-center justify-between gap-5 px-4 py-8 md:flex-row">
            <span class="flex items-center gap-3">
                <img src="{{ asset('images/logo-mark-white.png') }}" alt="" class="h-10 w-auto">
                <span class="text-xl font-bold">{{ __('سوق الساحل') }}</span>
            </span>

            <nav class="flex flex-wrap justify-center gap-x-7 gap-y-2" aria-label="{{ __('روابط مهمة') }}">
                <a href="{{ route('about') }}" class="hover:underline">{{ __('من نحن') }}</a>
                <a href="{{ route('terms') }}" class="hover:underline">{{ __('الشروط والأحكام') }}</a>
                <a href="{{ route('privacy') }}" class="hover:underline">{{ __('سياسة الخصوصية') }}</a>
                <a href="{{ route('contact') }}" class="hover:underline">{{ __('تواصل معنا') }}</a>
            </nav>

            <span class="text-center">© {{ date('Y') }} {{ __('سوق الساحل') }}. {{ __('جميع الحقوق محفوظة') }}</span>
        </div>
    </footer>

</body>

</html>