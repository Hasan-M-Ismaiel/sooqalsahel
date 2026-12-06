<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailOtpController extends Controller
{
    public function store(Request $request, EmailOtpService $otp): RedirectResponse
    {
        $request->validate(
            ['code' => ['required', 'digits:6']],
            [],
            ['code' => __('رمز التحقق')]
        );

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('account.listings.index');
        }

        $result = $otp->verify($user, $request->input('code'));

        if ($result === 'ok') {
            return redirect()->route('account.listings.index')
                ->with('status', __('تم توثيق بريدك الإلكتروني بنجاح.'));
        }

        return back()->withErrors(['code' => match ($result) {
            'expired' => __('انتهت صلاحية الرمز، اطلب رمزاً جديداً.'),
            'locked' => __('تجاوزت عدد المحاولات المسموح بها، اطلب رمزاً جديداً.'),
            'none' => __('لم يتم إرسال رمز بعد، اطلب رمزاً جديداً.'),
            default => __('الرمز غير صحيح، حاول مرة أخرى.'),
        }]);
    }
}