@props(['slug' => null])
@php
    $icons = [
        'cars' => 'phosphor-car-fill',
        'real-estate' => 'phosphor-house-fill',
        'electronics' => 'phosphor-device-mobile-fill',
        'furniture' => 'phosphor-couch-fill',
        'jobs' => 'phosphor-briefcase-fill',
        'services' => 'phosphor-wrench-fill',
        'clothing' => 'phosphor-t-shirt-fill',
    ];
    $name = $icons[$slug] ?? 'phosphor-squares-four-fill';
    $class = $attributes->get('class');

    try {
        $svg = svg($name, $class, ['aria-hidden' => 'true']);
    } catch (\Throwable) {
        $svg = svg('phosphor-squares-four-fill', $class, ['aria-hidden' => 'true']);
    }
@endphp
{{ $svg }}