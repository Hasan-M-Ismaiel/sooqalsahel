@php $banner = $getRecord(); @endphp

@if ($banner->payment_receipt)
    <a href="{{ route('banner-receipts.show', $banner) }}" target="_blank" rel="noopener">
        <img src="{{ route('banner-receipts.show', $banner) }}" alt=""
             style="max-height:420px;max-width:100%;border-radius:8px;border:1px solid #e2e8f0">
    </a>
@else
    <p style="color:#64748b">لا يوجد إشعار دفع مرفق</p>
@endif