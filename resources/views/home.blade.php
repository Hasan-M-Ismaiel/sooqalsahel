<x-site-layout>
    <section class="bg-teal-700 px-4 pb-16 pt-14 text-center text-white">
        <div class="mx-auto max-w-[1200px] space-y-5">
            <h1 class="text-3xl font-bold md:text-[38px]">{{ __('اعثر على ما تبحث عنه في الساحل السوري') }}</h1>
            <p class="text-[17px]">{{ __('بيع واشترِ بسهولة، وتواصل مع المعلن مباشرة عبر واتساب') }}</p>

            @include('partials.search-bar')

            <div class="flex flex-wrap justify-center gap-2.5">
                @foreach ($categories as $category)
                <a href="{{ route('listings.index', ['category' => $category->slug]) }}"
                    class="rounded-full bg-white px-[22px] py-2.5 text-sm font-semibold text-teal-700 hover:bg-teal-50">{{ $category->name }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <x-banner-carousel :banners="$banners" />

    <div class="mx-auto max-w-[1200px] space-y-12 px-4 py-12">
        @if ($featured->isNotEmpty())
        <section class="space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold">{{ __('الإعلانات المميزة') }}</h2>
                <a href="{{ route('listings.index', ['featured' => 1]) }}" class="text-sm font-semibold text-teal-700">{{ __('عرض الكل') }}</a>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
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
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($latest as $listing)
                <x-listing-card :listing="$listing" />
                @endforeach
            </div>
            {{ $latest->onEachSide(1)->links() }}
            @endif
        </section>
    </div>
</x-site-layout>