@php $listing = $getRecord(); @endphp

@if ($listing->payment_receipt)
    <a href="{{ route('receipts.show', $listing) }}" target="_blank" rel="noopener">
        <img src="{{ route('receipts.show', $listing) }}" alt=""
             style="max-height:420px;max-width:100%;border-radius:8px;border:1px solid #e2e8f0">
    </a>
@else
    <p style="color:#64748b">لا يوجد إشعار دفع مرفق</p>
@endif