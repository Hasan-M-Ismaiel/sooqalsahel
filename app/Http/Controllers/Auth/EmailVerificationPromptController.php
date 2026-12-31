<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailOtp;
use App\Services\EmailOtpService;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request, EmailOtpService $service): RedirectResponse|View
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('account.listings.index');
        }

        $otp = EmailOtp::where('user_id', $user->id)->first();
        $wait = $otp?->last_sent_at
            ? max(0, EmailOtpService::RESEND_SECONDS - (now()->timestamp - $otp->last_sent_at->timestamp))
            : 0;

        $channel = $otp?->channel ?? session('otp_channel', 'email');

        [$local, $domain] = explode('@', $user->email, 2);
        $maskedEmail = mb_substr($local, 0, 1).str_repeat('*', max(2, mb_strlen($local) - 1)).'@'.$domain;

        $smsNumber = $service->smsNumberFor($user);

        return view('auth.verify-email', [
            'channel' => $channel,
            'target' => ($channel === 'sms' && $otp?->destination) ? PhoneNumber::mask($otp->destination) : $maskedEmail,
            'smsMasked' => $smsNumber ? PhoneNumber::mask($smsNumber) : null,
            'wait' => $wait,
            'hasCode' => $otp && ! $otp->expires_at->isPast(),
        ]);
    }
}