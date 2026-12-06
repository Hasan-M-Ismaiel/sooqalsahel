<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class EmailOtpService
{
    public const TTL_MINUTES = 10;
    public const MAX_ATTEMPTS = 5;
    public const RESEND_SECONDS = 60;
    public const HOURLY_LIMIT = 5;

    /** @return string sent|cooldown|limit|failed */
    public function send(User $user): string
    {
        $record = EmailOtp::where('user_id', $user->id)->first();

        if ($record?->last_sent_at
            && now()->timestamp - $record->last_sent_at->timestamp < self::RESEND_SECONDS) {
            return 'cooldown';
        }

        $key = 'otp-send:'.$user->id;
        if (RateLimiter::tooManyAttempts($key, self::HOURLY_LIMIT)) {
            return 'limit';
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailOtp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => $this->hash($code),
                'expires_at' => now()->addMinutes(self::TTL_MINUTES),
                'attempts' => 0,
                'last_sent_at' => now(),
            ]
        );
        RateLimiter::hit($key, 3600);

        try {
            Mail::to($user->email)->send(new VerificationCodeMail($code));
        } catch (\Throwable $e) {
            report($e);
            // الرسالة لم تصل: نحذف الرمز ليظهر للمستخدم زر "إعادة الإرسال" فوراً
            EmailOtp::where('user_id', $user->id)->delete();

            return 'failed';
        }

        return 'sent';
    }

    /** @return string ok|invalid|expired|locked|none */
    public function verify(User $user, string $code): string
    {
        $record = EmailOtp::where('user_id', $user->id)->first();

        if (! $record) {
            return 'none';
        }
        if ($record->expires_at->isPast()) {
            return 'expired';
        }
        if ($record->attempts >= self::MAX_ATTEMPTS) {
            return 'locked';
        }

        if (! hash_equals($record->code_hash, $this->hash($code))) {
            $record->increment('attempts');

            return 'invalid';
        }

        $user->markEmailAsVerified();
        event(new Verified($user));
        $record->delete();

        return 'ok';
    }

    private function hash(string $code): string
    {
        return hash_hmac('sha256', $code, (string) config('app.key'));
    }
}