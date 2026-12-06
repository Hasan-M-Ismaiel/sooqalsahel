<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailOtp;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|View
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('account.listings.index');
        }

        $otp = EmailOtp::where('user_id', $user->id)->first();
        $wait = $otp?->last_sent_at
            ? max(0, EmailOtpService::RESEND_SECONDS - (now()->timestamp - $otp->last_sent_at->timestamp))
            : 0;

        [$local, $domain] = explode('@', $user->email, 2);
        $masked = mb_substr($local, 0, 1).str_repeat('*', max(2, mb_strlen($local) - 1)).'@'.$domain;

        return view('auth.verify-email', [
            'maskedEmail' => $masked,
            'wait' => $wait,
            'hasCode' => $otp && ! $otp->expires_at->isPast(),
        ]);
    }
}