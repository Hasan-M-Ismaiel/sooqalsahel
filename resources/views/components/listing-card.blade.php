@props(['listing'])
@php $image = $listing->images->first(); @endphp

<a href="{{ route('listings.show', $listing) }}"
   class="block overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:shadow-md">
    <div class="relative h-[190px] bg-[#E6ECEF]">
        @if ($image)
            <img src="{{ $image->url }}" alt="{{ $listing->title }}" class="h-full w-full object-cover" loading="lazy">
        @else
            <div class="flex h-full items-center justify-center text-[13px] text-slate-500">{{ __('لا توجد صورة') }}</div>
        @endif

        @if ($listing->is_featured)
            <span class="absolute start-3 top-3 rounded-md bg-amber-500 px-2.5 py-1 text-xs font-bold text-slate-900">{{ __('مميز') }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-2 p-3.5">
        <h3 class="line-clamp-2 min-h-[48px] text-[15px] font-semibold leading-6">{{ $listing->title }}</h3>
        <p class="text-lg font-bold text-teal-700">{{ number_format($listing->price) }} {{ __('ل.س') }}</p>
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span>{{ $listing->region->name }}</span>
            <span>{{ $listing->published_at?->diffForHumans() }}</span>
        </div>
    </div>
</a>