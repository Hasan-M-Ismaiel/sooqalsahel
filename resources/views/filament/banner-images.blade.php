@php $banner = $getRecord(); @endphp

<div style="display:flex;flex-wrap:wrap;gap:24px;align-items:flex-start">
    @foreach ([['نسخة الديسكتوب', $banner->desktop_url], ['نسخة الموبايل', $banner->mobile_url]] as [$label, $url])
        <div>
            <p style="margin-bottom:6px;font-size:13px;color:#64748b">{{ $label }}</p>
            @if ($url)
                <a href="{{ $url }}" target="_blank" rel="noopener">
                    <img src="{{ $url }}" alt="" style="max-width:100%;max-height:220px;border-radius:8px;border:1px solid #e2e8f0">
                </a>
            @else
                <p style="color:#64748b">لم تُرفع بعد</p>
            @endif
        </div>
    @endforeach
</div>