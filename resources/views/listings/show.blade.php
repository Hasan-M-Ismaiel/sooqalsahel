@php
$urls = $listing->images->map(fn ($i) => $i->url)->values();
$waText = __('مرحباً، أنا مهتم بإعلانك: :title', ['title' => $listing->title])."\n".route('listings.show', $listing);
$waLink = $listing->user->whatsapp
? 'https://wa.me/'.ltrim($listing->user->whatsapp, '+').'?text='.rawurlencode($waText)
: null;
@endphp

<x-site-layout :title="$listing->title">
    <div class="mx-auto max-w-[1200px] space-y-6 px-4 py-7">
        {{-- مسار التنقل --}}
        <nav class="flex flex-wrap items-center gap-2.5 text-[13px] text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-teal-700">{{ __('الرئيسية') }}</a>
            <span>‹</span>
            <a href="{{ route('listings.index', ['category' => $listing->category->slug]) }}" class="hover:text-teal-700">{{ $listing->category->name }}</a>
            <span>‹</span>
            <span class="font-semibold text-slate-900">{{ $listing->title }}</span>
        </nav>

        <div class="flex flex-col gap-6 lg:flex-row">
            {{-- العمود الرئيسي --}}
            <div class="min-w-0 flex-1 space-y-5">
                <div x-data="{ urls: @js($urls), active: 0 }" class="rounded-2xl border border-slate-200 bg-white p-3">
                    <div class="flex h-64 items-center justify-center overflow-hidden rounded-[10px] bg-[#E6ECEF] md:h-[440px]">
                        <template x-if="urls.length">
                            <img :src="urls[active]" alt="{{ $listing->title }}" class="h-full w-full object-contain">
                        </template>
                        <span x-show="!urls.length" class="text-slate-500">{{ __('لا توجد صورة') }}</span>
                    </div>
                    <div x-show="urls.length > 1" class="mt-2.5 grid grid-cols-5 gap-2.5">
                        <template x-for="(url, i) in urls" :key="i">
                            <button type="button" @click="active = i"
                                :class="active === i ? 'border-teal-700' : 'border-transparent'"
                                class="h-[84px] overflow-hidden rounded-lg border-2">
                                <img :src="url" alt="" class="h-full w-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>

                <div class="space-y-3.5 rounded-2xl border border-slate-200 bg-white p-6">
                    @if ($listing->is_featured)
                    <span class="inline-block rounded-md bg-amber-100 px-3 py-1 text-xs font-bold">{{ __('إعلان مميز') }}</span>
                    @endif
                    <h1 class="text-2xl font-bold leading-10 md:text-[28px]">{{ $listing->title }}</h1>
                    <p class="text-3xl font-bold text-teal-700">{{ number_format($listing->price) }} {{ __('ل.س') }}</p>
                    <div class="flex flex-wrap gap-2.5 text-[13px] text-slate-500">
                        <span class="rounded-full bg-[#F4F7F8] px-3.5 py-1.5">{{ $listing->region->name }}</span>
                        <span class="rounded-full bg-[#F4F7F8] px-3.5 py-1.5">{{ $listing->category->name }}</span>
                        <span class="rounded-full bg-[#F4F7F8] px-3.5 py-1.5">{{ $listing->published_at?->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="space-y-3 rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-xl font-bold">{{ __('وصف الإعلان') }}</h2>
                    <p class="whitespace-pre-line text-[15px] leading-7">{{ $listing->description }}</p>
                </div>
            </div>

            {{-- العمود الجانبي --}}
            <aside class="w-full space-y-4 lg:w-[360px]">
                <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-center gap-3.5">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-teal-50 text-[22px] font-bold text-teal-700">{{ mb_substr($listing->user->name, 0, 1) }}</span>
                        <div>
                            <p class="text-[17px] font-bold">{{ $listing->user->name }}</p>
                            <p class="text-[13px] text-slate-500">{{ __('عضو منذ') }} {{ $listing->user->created_at->format('Y') }}</p>
                        </div>
                    </div>
                    <p class="text-[13px] text-slate-500">{{ __('تواصل مع المعلن مباشرة خارج المنصة') }}</p>
                    @php
                    $phone = $listing->user->phone;
                    $dial = $listing->user->phone_dial;
                    $phoneIcon = '<svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                    </svg>';
                    @endphp

                    <div class="space-y-3">
                        @if ($waLink)
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                            class="flex h-[52px] items-center justify-center rounded-lg bg-green-700 text-base font-semibold text-white hover:bg-green-800">{{ __('تواصل عبر واتساب') }}</a>
                        @endif

                        @if ($phone)
                        {{-- موبايل: زر اتصال --}}
                        <a href="tel:{{ $dial }}"
                            class="flex h-[52px] items-center justify-center gap-2 rounded-lg border-2 border-teal-700 text-base font-semibold text-teal-700 hover:bg-teal-50 md:hidden">
                            {!! $phoneIcon !!} {{ __('اتصل الآن') }}
                        </a>

                        {{-- ديسكتوب: الرقم فقط بجانبه أيقونة هاتف --}}
                        <div class="hidden items-center justify-center gap-2 rounded-lg bg-slate-50 py-3 text-slate-700 md:flex">
                            {!! $phoneIcon !!}
                            <span dir="ltr" class="select-all text-lg font-bold tracking-wide">{{ $phone }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <dl class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white px-6 py-2 text-sm">
                    <div class="flex justify-between py-3.5">
                        <dt class="text-slate-500">{{ __('التصنيف') }}</dt>
                        <dd class="font-semibold">{{ $listing->category->name }}</dd>
                    </div>
                    <div class="flex justify-between py-3.5">
                        <dt class="text-slate-500">{{ __('المنطقة') }}</dt>
                        <dd class="font-semibold">{{ $listing->region->name }}</dd>
                    </div>
                    <div class="flex justify-between py-3.5">
                        <dt class="text-slate-500">{{ __('تاريخ النشر') }}</dt>
                        <dd class="font-semibold">{{ $listing->published_at?->format('Y/m/d') }}</dd>
                    </div>
                    <div class="flex justify-between py-3.5">
                        <dt class="text-slate-500">{{ __('رقم الإعلان') }}</dt>
                        <dd class="font-semibold">{{ $listing->id }}</dd>
                    </div>
                </dl>

                <div class="space-y-2 rounded-2xl bg-amber-100 p-5">
                    <p class="font-bold">{{ __('نصائح للأمان') }}</p>
                    <p class="text-[13px] leading-[22px]">{{ __('عاين الغرض شخصياً قبل الدفع، ولا تحوّل أي مبلغ مقدماً لشخص لا تعرفه.') }}</p>
                </div>
            </aside>
        </div>
    </div>
</x-site-layout>