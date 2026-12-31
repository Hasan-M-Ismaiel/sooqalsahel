@props(['variant' => 'color', 'img' => 'h-12 sm:h-14', 'alwaysText' => false])
@php
    $white = $variant === 'white';
    $file = 'images/logo-horizontal-'.app()->getLocale().($white ? '-white' : '').'.png';
    $hasLockup = file_exists(public_path($file));
@endphp

@if ($hasLockup)
    <img src="{{ asset($file) }}" alt="{{ __('سوق الساحل') }}" {{ $attributes->merge(['class' => $img.' w-auto']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex items-center gap-2.5']) }}>
        <img src="{{ asset($white ? 'images/logo-mark-white.png' : 'images/logo-mark.png') }}" alt="" class="h-10 w-auto">
        <span class="{{ $alwaysText ? '' : 'hidden sm:inline' }} text-[22px] font-bold {{ $white ? 'text-white' : 'text-[#004b44]' }}">{{ __('سوق الساحل') }}</span>
    </span>
@endif