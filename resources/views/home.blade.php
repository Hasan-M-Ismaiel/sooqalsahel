<x-site-layout>
    {{-- الهيرو --}}
    <section class="relative isolate overflow-hidden bg-teal-800 px-4 pb-10 pt-12 text-center text-white md:pb-14 md:pt-16">
        @php
        $heroDesktop = file_exists(public_path('images/hero.webp'));
        $heroMobile = file_exists(public_path('images/hero-mobile.webp'));
        @endphp
        @if ($heroDesktop || $heroMobile)
        <picture>
            @if ($heroDesktop && $heroMobile)
            <source media="(min-width: 1024px)" srcset="{{ asset('images/hero.webp') }}">
            @endif
            <img src="{{ asset($heroMobile ? 'images/hero-mobile.webp' : 'images/hero.webp') }}" alt="" aria-hidden="true" fetchpriority="high"
                class="absolute inset-0 -z-20 h-full w-full object-cover {{ $heroMobile ? 'object-top lg:object-center' : '' }}">
        </picture>
        @endif
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-teal-900/60 via-teal-800/75 to-teal-800/95"></div>

        <div class="mx-auto max-w-[1200px] space-y-5">
            <h1 class="text-3xl font-bold leading-snug drop-shadow-md md:text-[40px]">{{ __('اعثر على ما تبحث عنه في الساحل السوري') }}</h1>
            <p class="text-base drop-shadow md:text-[17px]">{{ __('بيع واشترِ بسهولة، وتواصل مع المعلن مباشرة عبر واتساب') }}</p>

            @include('partials.search-bar')
        </div>
    </section>

    {{-- التصنيفات --}}
    <section class="bg-teal-50 px-4 py-9">
        <div class="mx-auto max-w-[1200px] space-y-6">
            <div class="flex items-center gap-4">
                <span class="h-px flex-1 bg-teal-700/25"></span>
                <h2 class="text-lg font-bold text-slate-800 md:text-xl">{{ __('تصفح حسب التصنيف') }}</h2>
                <span class="h-px flex-1 bg-teal-700/25"></span>
            </div>

            <div class="grid grid-cols-4 gap-3 md:grid-cols-8 md:gap-4">
                @foreach ($categories as $category)
                <a href="{{ route('listings.index', ['category' => $category->slug]) }}"
                    class="flex flex-col items-center gap-2 rounded-2xl bg-white px-1 py-4 text-center shadow-sm ring-1 ring-teal-100 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-teal-600">
                    <x-category-icon :slug="$category->slug" class="h-8 w-8 text-teal-700" />
                    <span class="text-[13px] font-semibold leading-tight text-slate-800 md:text-sm">{{ $category->name }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- بانرات الشركات --}}
    <x-banner-carousel :banners="$banners" />

    <div class="mx-auto max-w-[1200px] space-y-12 px-4 py-12">
        @if ($featured->isNotEmpty())
        <section class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold">{{ __('الإعلانات المميزة') }}</h2>
                <a href="{{ route('listings.index', ['featured' => 1]) }}" class="text-sm font-semibold text-teal-700">{{ __('عرض الكل') }}</a>
            </div>
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
                @foreach ($featured as $listing)
                <x-listing-card :listing="$listing" />
                @endforeach
            </div>
        </section>
        @endif

        <section class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold">{{ __('أحدث الإعلانات') }}</h2>
                <a href="{{ route('listings.index') }}" class="text-sm font-semibold text-teal-700">{{ __('عرض الكل') }}</a>
            </div>

            @if ($latest->isEmpty())
            <p class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">{{ __('لا توجد إعلانات بعد') }}</p>
            @else
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
                @foreach ($latest as $listing)
                <x-listing-card :listing="$listing" />
                @endforeach
            </div>
            {{ $latest->onEachSide(1)->links() }}
            @endif
        </section>
    </div>
</x-site-layout>