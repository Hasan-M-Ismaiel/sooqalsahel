@php
$rtl = app()->getLocale() === 'ar';
$align = $rtl ? 'right' : 'left';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">

<body style="margin:0;padding:24px;background:#f4f7f8;font-family:Tahoma,Arial,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table role="presentation" width="480" cellpadding="0" cellspacing="0"
                    style="max-width:480px;width:100%;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;">
                    <tr>
                        <td style="padding:28px; direction:{{ $rtl ? 'rtl' : 'ltr' }}; text-align:{{ $align }}; color:#0f172a;">
                            @php
                            $lockup = file_exists(public_path('images/logo-horizontal-'.app()->getLocale().'.png'))
                            ? 'images/logo-horizontal-'.app()->getLocale().'.png'
                            : null;
                            @endphp

                            @if ($lockup)
                            <img src="{{ asset($lockup) }}" alt="{{ __('سوق الساحل') }}" height="48"
                                style="display:block;border:0;height:48px;width:auto;margin:0 0 16px;">
                            @else
                            <table role="presentation" dir="{{ $rtl ? 'rtl' : 'ltr' }}" cellpadding="0" cellspacing="0" style="margin:0 0 16px;">
                                <tr>
                                    <td style="padding-{{ $rtl ? 'left' : 'right' }}:10px;">
                                        <img src="{{ asset('images/logo-mark.png') }}" alt="" height="40" style="display:block;border:0;height:40px;width:auto;">
                                    </td>
                                    <td style="font-size:22px;font-weight:bold;color:#004b44;">{{ __('سوق الساحل') }}</td>
                                </tr>
                            </table>
                            @endif
                            <p style="margin:0 0 8px;font-size:16px;font-weight:bold;">{{ __('رمز التحقق من بريدك الإلكتروني') }}</p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:24px;">{{ __('أدخل الرمز التالي في صفحة التأكيد لإكمال إنشاء حسابك:') }}</p>
                            <p dir="ltr" style="margin:0 0 20px;padding:16px;background:#e3f4f2;border-radius:10px;text-align:center;font-size:36px;font-weight:bold;letter-spacing:10px;color:#0f766e;">{{ $code }}</p>
                            <p style="margin:0 0 8px;font-size:13px;color:#64748b;">{{ __('الرمز صالح لمدة :minutes دقائق.', ['minutes' => \App\Services\EmailOtpService::TTL_MINUTES]) }}</p>
                            <p style="margin:0;font-size:13px;color:#64748b;">{{ __('إذا لم تطلب هذا الرمز فتجاهل هذه الرسالة، ولا تشاركه مع أحد.') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>