@php
    $wa = config('souq.contact_whatsapp');
    $mail = config('souq.contact_email');
@endphp

<x-static-page :title="__('تواصل معنا')">
    <p>{{ __('يسعدنا تواصلك معنا لأي استفسار أو اقتراح أو مشكلة تواجهك.') }}</p>
    <p>{{ __('للإبلاغ عن إعلان مخالف، أرسل لنا رقم الإعلان (يظهر في صفحة الإعلان) مع سبب الإبلاغ.') }}</p>

    @if ($wa || $mail)
        <div class="flex flex-col gap-3 pt-2 sm:flex-row">
            @if ($wa)
                <a href="https://wa.me/{{ ltrim($wa, '+') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex h-12 items-center justify-center rounded-lg bg-green-700 px-6 font-semibold text-white hover:bg-green-800">{{ __('تواصل عبر واتساب') }}</a>
            @endif
            @if ($mail)
                <a href="mailto:{{ $mail }}" dir="ltr"
                   class="inline-flex h-12 items-center justify-center rounded-lg border border-slate-200 px-6 font-semibold hover:bg-slate-50">{{ $mail }}</a>
            @endif
        </div>
    @else
        <p class="rounded-lg bg-amber-100 p-4 text-sm">{{ __('وسائل التواصل ستتوفر قريباً.') }}</p>
    @endif
</x-static-page>