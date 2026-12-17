@props(['listing'])
@php
    $image = $listing->images->first();
    $sold = (bool) $listing->sold_at;
@endphp

<a href="{{ route('listings.show', $listing) }}"
   class="block min-w-0 overflow-hidden rounded-lg border border-slate-200 bg-white transition hover:shadow-md sm:rounded-xl">
    <div class="relative aspect-square bg-[#E6ECEF] sm:aspect-auto sm:h-[190px]">
        @if ($image)
            <img src="{{ $image->url }}" alt="{{ $listing->title }}" class="h-full w-full object-cover {{ $sold ? 'grayscale' : '' }}" loading="lazy">
        @else
            <div class="flex h-full items-center justify-center px-1 text-center text-[9px] text-slate-500 sm:text-[13px]">{{ __('لا توجد صورة') }}</div>
        @endif

        @if ($listing->is_featured && ! $sold)
            <span class="absolute start-1 top-1 rounded bg-amber-500 px-1.5 py-0.5 text-[9px] font-bold text-slate-900 sm:start-3 sm:top-3 sm:rounded-md sm:px-2.5 sm:py-1 sm:text-xs">{{ __('مميز') }}</span>
        @endif

        @if ($sold)
            <div class="absolute inset-0 flex items-center justify-center bg-slate-900/45 p-1">
                <span class="rounded bg-slate-900/85 px-1.5 py-0.5 text-center text-[10px] font-bold leading-tight text-white sm:rounded-md sm:px-3 sm:py-1.5 sm:text-sm">{{ $listing->closed_label }}</span>
            </div>
        @endif
    </div>

    <div class="flex flex-col gap-1 p-1.5 sm:gap-2 sm:p-3.5">
        <h3 class="line-clamp-2 min-h-[32px] text-[11px] font-semibold leading-4 sm:min-h-[48px] sm:text-[15px] sm:leading-6">{{ $listing->title }}</h3>

        <p class="break-words text-[11px] font-bold leading-4 {{ $sold ? 'text-slate-400' : 'text-teal-700' }} sm:text-lg sm:leading-normal">
            {{ number_format($listing->price) }}
            <span class="block text-[9px] font-semibold sm:inline sm:text-lg sm:font-bold">{{ __('ل.س') }}</span>
        </p>

        <div class="flex items-center justify-between gap-1 text-[10px] text-slate-500 sm:text-xs">
            <span class="truncate">{{ $listing->region->name }}</span>
            <span class="hidden shrink-0 sm:inline">{{ $listing->published_at?->diffForHumans() }}</span>
        </div>
    </div>
</a>