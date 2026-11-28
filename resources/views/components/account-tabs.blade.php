@props(['active' => 'listings'])
@php
    $tabs = [
        'listings' => [__('إعلانات الأفراد'), route('account.listings.index')],
        'banners' => [__('بانرات الشركات'), route('account.banners.index')],
    ];
@endphp

<div class="flex gap-6 border-b border-slate-200">
    @foreach ($tabs as $key => [$label, $url])
        <a href="{{ $url }}"
           class="-mb-px border-b-2 pb-3 text-sm font-bold {{ $active === $key ? 'border-teal-700 text-teal-700' : 'border-transparent text-slate-500 hover:text-slate-900' }}">{{ $label }}</a>
    @endforeach
</div>