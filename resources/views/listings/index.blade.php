<x-site-layout :title="__('الإعلانات')">
    <section class="bg-teal-700 px-4 py-8">
        @include('partials.search-bar')
    </section>

    <div class="mx-auto max-w-[1200px] space-y-6 px-4 py-10">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">{{ __('نتائج البحث') }}</h1>
            <span class="text-sm text-slate-500">{{ $listings->total() }} {{ __('إعلان') }}</span>
        </div>

        @if ($listings->isEmpty())
            <p class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">{{ __('ما في نتائج مطابقة، جرّب كلمات أو فلاتر مختلفة') }}</p>
        @else
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
                @foreach ($listings as $listing)
                    <x-listing-card :listing="$listing" />
                @endforeach
            </div>
            {{ $listings->onEachSide(1)->links() }}
        @endif
    </div>
</x-site-layout>