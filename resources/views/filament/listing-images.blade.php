@php $images = $getRecord()->images; @endphp

@if ($images->isEmpty())
    <p style="color:#64748b">لا توجد صور</p>
@else
    <div style="display:flex;flex-wrap:wrap;gap:12px">
        @foreach ($images as $image)
            <a href="{{ $image->url }}" target="_blank" rel="noopener">
                <img src="{{ $image->url }}" alt="" style="height:160px;border-radius:8px;object-fit:cover">
            </a>
        @endforeach
    </div>
@endif