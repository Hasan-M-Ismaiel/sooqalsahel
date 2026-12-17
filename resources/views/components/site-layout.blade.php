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
    @php
    $item = 'flex min-h-[48px] w-full items-center gap-3 rounded-lg px-2 text-start text-[15px] font-semibold text-slate-800 hover:bg-slate-50';
    $ghost = 'inline-flex h-[42px] items-center rounded-lg border border-slate-200 px-5 text-sm font-semibold hover:bg-slate-50';
    @endphp

    <header class="relative border-b border-slate-200 bg-white"
        x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
        <div class="mx-auto flex h-[76px] max-w-[1200px] items-center justify-between gap-3 px-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="{{ __('سوق الساحل') }}">
                <img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-10 w-auto">
                <span class="hidden text-[22px] font-bold text-[#003935] sm:inline">{{ __('سوق الساحل') }}</span>
            </a>

            {{-- الكمبيوتر والتابلت --}}
            <div class="hidden items-center gap-3 md:flex">
                @auth
                @if (auth()->user()->isAdmin())
                <a href="{{ url('/admin') }}" class="{{ $ghost }} hidden lg:inline-flex">{{ __('لوحة الإدارة') }}</a>
                @endif
                <a href="{{ route('dashboard') }}" class="{{ $ghost }}">{{ __('حسابي') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="h-[42px] rounded-lg border border-slate-200 px-5 text-sm font-semibold hover:bg-slate-50">{{ __('تسجيل الخروج') }}</button>
                </form>
                @else
                <a href="{{ route('login') }}" class="{{ $ghost }}">{{ __('تسجيل الدخول') }}</a>
                <a href="{{ route('register') }}" class="inline-flex h-[42px] items-center rounded-lg border border-teal-700 px-5 text-sm font-semibold text-teal-700 hover:bg-teal-50">{{ __('إنشاء حساب') }}</a>
                @endauth

                <a href="{{ route('lang.switch', $other) }}" hreflang="{{ $other }}"
                    class="inline-flex h-[42px] items-center rounded-lg border border-slate-200 px-3 text-sm font-semibold hover:bg-slate-50">{{ $other === 'en' ? 'EN' : 'عربي' }}</a>

                <a href="{{ route('account.new') }}" class="inline-flex h-[42px] items-center rounded-lg bg-teal-700 px-5 text-sm font-semibold text-white hover:bg-teal-800">+ {{ __('أضف إعلانك') }}</a>
            </div>

            {{-- الموبايل --}}
            <div class="flex items-center gap-2 md:hidden">
                <a href="{{ route('account.new') }}" class="inline-flex h-10 items-center rounded-lg bg-teal-700 px-3 text-sm font-semibold text-white hover:bg-teal-800">+ {{ __('أضف إعلانك') }}</a>

                <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="mobile-menu" aria-label="{{ __('القائمة') }}"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <x-phosphor-list-bold x-show="!open" class="h-5 w-5" aria-hidden="true" />
                    <x-phosphor-x-bold x-show="open" x-cloak class="h-5 w-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        {{-- قائمة الموبايل --}}
        <div id="mobile-menu" x-show="open" x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="absolute inset-x-0 top-full z-40 border-b border-slate-200 bg-white shadow-lg md:hidden">
            <nav class="mx-auto max-w-[1200px] px-4 py-2" aria-label="{{ __('القائمة') }}">
                @auth
                <div class="flex items-center gap-3 border-b border-slate-100 py-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-teal-50 text-lg font-bold text-teal-700">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                    <div class="min-w-0">
                        <p class="truncate font-bold">{{ auth()->user()->name }}</p>
                        <p dir="ltr" class="truncate text-start text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}" class="{{ $item }}">
                    <x-phosphor-user-fill class="h-5 w-5 text-teal-700" aria-hidden="true" /> {{ __('حسابي') }}
                </a>
                <a href="{{ route('profile.edit') }}" class="{{ $item }}">
                    <x-phosphor-pencil-simple-bold class="h-5 w-5 text-teal-700" aria-hidden="true" /> {{ __('تعديل بياناتي') }}
                </a>
                @if (auth()->user()->isAdmin())
                <a href="{{ url('/admin') }}" class="{{ $item }}">
                    <x-phosphor-shield-check-bold class="h-5 w-5 text-teal-700" aria-hidden="true" /> {{ __('لوحة الإدارة') }}
                </a>
                @endif
                @else
                <a href="{{ route('login') }}" class="{{ $item }}">
                    <x-phosphor-sign-in-bold class="h-5 w-5 text-teal-700" aria-hidden="true" /> {{ __('تسجيل الدخول') }}
                </a>
                <a href="{{ route('register') }}" class="{{ $item }}">
                    <x-phosphor-user-plus-bold class="h-5 w-5 text-teal-700" aria-hidden="true" /> {{ __('إنشاء حساب') }}
                </a>
                @endauth

                <a href="{{ route('lang.switch', $other) }}" hreflang="{{ $other }}" class="{{ $item }}">
                    <x-phosphor-globe-bold class="h-5 w-5 text-teal-700" aria-hidden="true" /> {{ $other === 'en' ? 'English' : 'العربية' }}
                </a>

                @auth
                <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-100 pt-1">
                    @csrf
                    <button type="submit" class="{{ $item }} !text-red-600 hover:!bg-red-50">
                        <x-phosphor-sign-out-bold class="h-5 w-5" aria-hidden="true" /> {{ __('تسجيل الخروج') }}
                    </button>
                </form>
                @endauth
            </nav>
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