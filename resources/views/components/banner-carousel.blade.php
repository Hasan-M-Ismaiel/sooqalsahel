@props(['banners'])

@if ($banners->isNotEmpty())
    @php $rotateMs = config('souq.banner.rotate_seconds') * 1000; @endphp

    <section class="mx-auto max-w-[1200px] px-4 pt-10" aria-label="{{ __('إعلانات الشركات') }}"
             x-data="{
                 i: 0,
                 n: {{ $banners->count() }},
                 timer: null,
                 reduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                 start() {
                     if (this.n > 1 && !this.reduced && !this.timer) {
                         this.timer = setInterval(() => { this.i = (this.i + 1) % this.n }, {{ $rotateMs }})
                     }
                 },
                 stop() { clearInterval(this.timer); this.timer = null }
             }"
             x-init="start()" @mouseenter="stop()" @mouseleave="start()" @focusin="stop()" @focusout="start()">

        <div class="relative aspect-[2/1] overflow-hidden rounded-2xl border border-slate-200 bg-[#E6ECEF] md:aspect-[4/1]">
            @foreach ($banners as $k => $banner)
                <a href="{{ $banner->target_url }}" target="_blank" rel="noopener noreferrer sponsored"
                   class="absolute inset-0 block transition-opacity duration-500"
                   :class="i === {{ $k }} ? 'opacity-100' : 'pointer-events-none opacity-0'"
                   :aria-hidden="i !== {{ $k }}" :tabindex="i === {{ $k }} ? 0 : -1">
                    <picture>
                        <source media="(min-width: 768px)" srcset="{{ $banner->desktop_url }}">
                        <img src="{{ $banner->mobile_url }}" alt="{{ $banner->company->name }}"
                             class="h-full w-full object-cover" @if ($k > 0) loading="lazy" @endif>
                    </picture>
                </a>
            @endforeach

            <span class="pointer-events-none absolute end-3 top-3 rounded bg-black/50 px-2 py-0.5 text-[11px] text-white">{{ __('إعلان مدفوع') }}</span>
        </div>

        @if ($banners->count() > 1)
            <div class="mt-3 flex justify-center gap-2">
                @foreach ($banners as $k => $banner)
                    <button type="button" @click="i = {{ $k }}" aria-label="{{ __('البانر رقم :n', ['n' => $k + 1]) }}"
                            class="h-2.5 rounded-full transition-all"
                            :class="i === {{ $k }} ? 'w-6 bg-teal-700' : 'w-2.5 bg-slate-300'"></button>
                @endforeach
            </div>
        @endif
    </section>
@endif