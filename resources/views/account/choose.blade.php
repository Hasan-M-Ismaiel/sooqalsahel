@php $minPrice = min(config('souq.banner.durations')); @endphp

<x-site-layout :title="__('أضف إعلانك')">
    <div class="mx-auto max-w-[900px] space-y-8 px-4 py-12">
        <div class="space-y-2 text-center">
            <h1 class="text-3xl font-bold">{{ __('ما نوع الإعلان الذي تريد نشره؟') }}</h1>
            <p class="text-slate-500">{{ __('اختر النوع المناسب لك للمتابعة') }}</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <a href="{{ route('account.listings.create') }}"
               class="group flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-7 transition hover:border-teal-700 hover:shadow-md">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-teal-50 text-teal-700">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                </span>
                <h2 class="text-xl font-bold">{{ __('إعلان فردي') }}</h2>
                <p class="text-[15px] leading-7 text-slate-600">{{ __('بع أو أجّر غرضاً: سيارة أو عقاراً أو جهازاً أو غيرها. يظهر ضمن قوائم الإعلانات بعد المراجعة.') }}</p>
                <p class="text-sm text-slate-500">{{ __('رسوم النشر:') }} {{ number_format(config('souq.listing_fee')) }} {{ __('ل.س') }}</p>
                <span class="mt-auto inline-flex h-12 items-center justify-center rounded-lg bg-teal-700 font-semibold text-white group-hover:bg-teal-800">{{ __('ابدأ إعلاناً فردياً') }}</span>
            </a>

            <a href="{{ route('account.banners.create') }}"
               class="group flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-7 transition hover:border-teal-700 hover:shadow-md">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 8h2M13 8h2M9 12h2M13 12h2M10 21v-4h4v4"/></svg>
                </span>
                <h2 class="text-xl font-bold">{{ __('إعلان شركة') }}</h2>
                <p class="text-[15px] leading-7 text-slate-600">{{ __('بانر عريض يظهر في أعلى الصفحة الرئيسية قبل كل الإعلانات. ارفع تصميمك أو دعنا نصممه لك.') }}</p>
                <p class="text-sm text-slate-500">{{ __('تبدأ الأسعار من') }} {{ number_format($minPrice) }} {{ __('ل.س') }}</p>
                <span class="mt-auto inline-flex h-12 items-center justify-center rounded-lg border border-teal-700 font-semibold text-teal-700 group-hover:bg-teal-50">{{ __('ابدأ إعلان شركة') }}</span>
            </a>
        </div>
    </div>
</x-site-layout>