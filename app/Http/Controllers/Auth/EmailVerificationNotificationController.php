<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Rules\Turnstile;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request, EmailOtpService $otp): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('account.listings.index');
        }

        $request->validate(
            ['cf-turnstile-response' => Turnstile::rules()],
            [],
            ['cf-turnstile-response' => __('التحقق الأمني')]
        );

        $channel = $request->input('channel') === 'sms' ? 'sms' : 'email';

        return back()->with('otp_status', $otp->send($user, $channel));
    }
}