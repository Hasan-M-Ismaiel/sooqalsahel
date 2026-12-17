@php
$badges = [
'pending' => [__('قيد المراجعة'), 'bg-amber-100 text-amber-800'],
'approved' => [__('منشور'), 'bg-green-100 text-green-800'],
'rejected' => [__('مرفوض'), 'bg-red-100 text-red-700'],
];
$tabs = [
['key' => null, 'label' => __('الكل'), 'count' => $counts->sum()],
['key' => 'pending', 'label' => __('قيد المراجعة'), 'count' => $counts['pending'] ?? 0],
['key' => 'approved', 'label' => __('منشور'), 'count' => $counts['approved'] ?? 0],
['key' => 'rejected', 'label' => __('مرفوض'), 'count' => $counts['rejected'] ?? 0],
];
@endphp

<x-site-layout :title="__('إعلاناتي')">
    <div class="mx-auto max-w-[1200px] space-y-6 px-4 py-8">
        @if (session('status'))
        <div class="rounded-lg bg-green-100 p-4 text-sm font-semibold text-green-800">{{ session('status') }}</div>
        @endif

        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-teal-50 text-[22px] font-bold text-teal-700">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <div>
                    <p class="text-lg font-bold">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-slate-500">{{ auth()->user()->email }}</p>
                    <p dir="ltr" class="text-start text-sm text-slate-500">{{ auth()->user()->whatsapp }}</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('profile.edit') }}" class="inline-flex h-[42px] items-center rounded-lg border border-slate-200 px-5 text-sm font-semibold hover:bg-slate-50">{{ __('تعديل بياناتي') }}</a>
                <a href="{{ route('account.new') }}" class="inline-flex h-[42px] items-center rounded-lg bg-teal-700 px-5 text-sm font-semibold text-white hover:bg-teal-800">+ {{ __('إضافة إعلان') }}</a>
            </div>
        </div>

        <x-account-tabs active="listings" />

        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $tab)
            @php $active = $status === $tab['key']; @endphp
            <a href="{{ route('account.listings.index', array_filter(['status' => $tab['key']])) }}"
                class="rounded-full px-5 py-2 text-sm font-semibold {{ $active ? 'bg-teal-700 text-white' : 'border border-slate-200 bg-white hover:border-teal-700' }}">
                {{ $tab['label'] }} ({{ $tab['count'] }})
            </a>
            @endforeach
        </div>

        <div class="space-y-3">
            @forelse ($listings as $listing)
            @php
            $img = $listing->images->first();
            [$label, $cls] = $badges[$listing->status];
            @endphp
            <article class="rounded-xl border border-slate-200 bg-white p-4">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="h-[72px] w-24 shrink-0 overflow-hidden rounded-lg bg-[#E6ECEF]">
                        @if ($img)
                        <img src="{{ $img->url }}" alt="" class="h-full w-full object-cover">
                        @endif
                    </div>

                    <div class="min-w-0 flex-1 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="truncate font-semibold">{{ $listing->title }}</h3>
                            <span class="rounded-md px-2.5 py-1 text-xs font-bold {{ $cls }}">{{ $label }}</span>
                            @if ($listing->is_featured)
                            <span class="rounded-md bg-amber-500 px-2.5 py-1 text-xs font-bold">{{ __('مميز') }}</span>
                            @endif
                            @if ($listing->sold_at)
                            <span class="rounded-md bg-slate-900 px-2.5 py-1 text-xs font-bold text-white">{{ $listing->closed_label }}</span>
                            @endif
                        </div>
                        <p class="font-bold text-teal-700">{{ number_format($listing->price) }} {{ __('ل.س') }}</p>
                        <p class="text-xs text-slate-500">{{ $listing->region->name }} · {{ $listing->category->name }} · {{ $listing->created_at->format('Y/m/d') }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        @if ($listing->status === 'approved')
                        <a href="{{ route('listings.show', $listing) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">{{ __('عرض') }}</a>
                        @endif
                        @if ($listing->status === 'approved')
                        <form method="POST" action="{{ route('listings.sold', $listing) }}"
                            @unless ($listing->sold_at) onsubmit="return confirm(@js(__('تحديد الإعلان كـ «:label»؟', ['label' => $listing->closed_label])))" @endunless>
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">
                                {{ $listing->sold_at ? __('إعادة كمتاح') : $listing->close_action_label }}
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('account.listings.edit', $listing) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">{{ __('تعديل') }}</a>
                        <form method="POST" action="{{ route('account.listings.destroy', $listing) }}"
                            onsubmit="return confirm(@js(__('هل أنت متأكد من حذف هذا الإعلان؟')))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">{{ __('حذف') }}</button>
                        </form>
                    </div>
                </div>

                @if ($listing->status === 'rejected' && $listing->rejection_reason)
                <div class="mt-3 rounded-lg bg-red-50 p-3 text-sm leading-6 text-red-700">
                    <strong>{{ __('سبب الرفض:') }}</strong> {{ $listing->rejection_reason }}
                </div>
                @endif
            </article>
            @empty
            <p class="rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500">{{ __('لا توجد إعلانات هنا بعد') }}</p>
            @endforelse
        </div>

        {{ $listings->onEachSide(1)->links() }}
    </div>
</x-site-layout>