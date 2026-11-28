@php
    $badges = [
        'awaiting_design' => [__('بانتظار التصميم'), 'bg-sky-100 text-sky-800'],
        'pending' => [__('قيد المراجعة'), 'bg-amber-100 text-amber-800'],
        'approved' => [__('منشور'), 'bg-green-100 text-green-800'],
        'rejected' => [__('مرفوض'), 'bg-red-100 text-red-700'],
    ];
@endphp

<x-site-layout :title="__('بانرات الشركات')">
    <div class="mx-auto max-w-[1200px] space-y-6 px-4 py-8">
        @if (session('status'))
            <div class="rounded-lg bg-green-100 p-4 text-sm font-semibold text-green-800">{{ session('status') }}</div>
        @endif

        <div class="flex items-center justify-between gap-3">
            <h1 class="text-2xl font-bold">{{ __('إعلاناتي') }}</h1>
            <a href="{{ route('account.new') }}" class="inline-flex h-[42px] items-center rounded-lg bg-teal-700 px-5 text-sm font-semibold text-white hover:bg-teal-800">+ {{ __('أضف إعلانك') }}</a>
        </div>

        <x-account-tabs active="banners" />

        <div class="space-y-3">
            @forelse ($banners as $banner)
                @php
                    $expired = $banner->status === 'approved' && $banner->ends_at?->isPast();
                    [$label, $cls] = $expired ? [__('منتهي'), 'bg-slate-200 text-slate-700'] : $badges[$banner->status];
                @endphp
                <article class="rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <div class="flex h-16 w-full shrink-0 items-center justify-center overflow-hidden rounded-lg bg-[#E6ECEF] sm:w-48">
                            @if ($banner->desktop_url)
                                <img src="{{ $banner->desktop_url }}" alt="" class="h-full w-full object-cover">
                            @else
                                <span class="px-2 text-center text-xs text-slate-500">{{ __('بانتظار التصميم') }}</span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="truncate font-semibold">{{ $banner->company->name }}</h3>
                                <span class="rounded-md px-2.5 py-1 text-xs font-bold {{ $cls }}">{{ $label }}</span>
                            </div>
                            <p class="text-sm text-slate-600">
                                {{ $banner->design_mode === 'self' ? __('تصميم الشركة') : __('تصميم من فريق سوق الساحل') }}
                                @if ($banner->duration_days) · {{ $banner->duration_days }} {{ __('يوم') }} @endif
                            </p>
                            @if ($banner->status === 'approved' && $banner->ends_at)
                                <p class="text-xs text-slate-500">{{ __('ينتهي في') }} {{ $banner->ends_at->format('Y/m/d') }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('account.banners.edit', $banner) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">{{ __('تعديل') }}</a>
                            <form method="POST" action="{{ route('account.banners.destroy', $banner) }}"
                                  onsubmit="return confirm(@js(__('هل أنت متأكد من حذف هذا البانر؟')))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">{{ __('حذف') }}</button>
                            </form>
                        </div>
                    </div>

                    @if ($banner->status === 'awaiting_design')
                        <div class="mt-3 rounded-lg bg-sky-50 p-3 text-sm leading-6 text-sky-800">{{ __('فريق التصميم سيتواصل معك قريباً عبر واتساب الشركة.') }}</div>
                    @endif

                    @if ($banner->status === 'rejected' && $banner->rejection_reason)
                        <div class="mt-3 rounded-lg bg-red-50 p-3 text-sm leading-6 text-red-700">
                            <strong>{{ __('سبب الرفض:') }}</strong> {{ $banner->rejection_reason }}
                        </div>
                    @endif
                </article>
            @empty
                <p class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">{{ __('لا توجد بانرات بعد') }}</p>
            @endforelse
        </div>

        {{ $banners->onEachSide(1)->links() }}
    </div>
</x-site-layout>