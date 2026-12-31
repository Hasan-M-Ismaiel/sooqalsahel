<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Models\EmailOtp;
use App\Models\User;
use App\Services\Sms\SmsGateway;
use App\Support\PhoneNumber;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class EmailOtpService
{
    public const TTL_MINUTES = 10;
    public const MAX_ATTEMPTS = 5;
    public const RESEND_SECONDS = 60;
    public const HOURLY_LIMIT = 5;

    public function __construct(private SmsGateway $sms)
    {
    }

    /** الرقم السوري المتاح للإرسال إليه (واتساب أولاً ثم الهاتف) */
    public function smsNumberFor(User $user): ?string
    {
        if (! config('sms.enabled')) {
            return null;
        }

        return PhoneNumber::syrianMobile($user->whatsapp) ?? PhoneNumber::syrianMobile($user->phone);
    }

    /** @return string sent|cooldown|limit|failed|unavailable */
    public function send(User $user, string $channel = 'email'): string
    {
        // قفل لمنع الضغط المزدوج من إرسال رسالتين (وخصم وحدتين)
        $lock = Cache::lock('otp-lock:'.$user->id, 15);
        if (! $lock->get()) {
            return 'cooldown';
        }

        try {
            return $this->issue($user, $channel);
        } finally {
            $lock->release();
        }
    }

    private function issue(User $user, string $channel): string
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

        $number = null;
        if ($channel === 'sms') {
            $number = $this->smsNumberFor($user);
            if (! $number) {
                return 'unavailable';
            }

            $gate = $this->smsGate($user, $number);
            if ($gate !== 'ok') {
                return $gate;
            }
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        RateLimiter::hit($key, 3600);

        $result = $channel === 'sms'
            ? $this->deliverSms($user, $number, $code)
            : $this->deliverEmail($user, $code);

        if ($result !== 'sent') {
            return $result; // الرمز القديم (إن وُجد) يبقى صالحاً
        }

        EmailOtp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => $this->hash($code),
                'channel' => $channel,
                'destination' => $number,
                'expires_at' => now()->addMinutes(self::TTL_MINUTES),
                'attempts' => 0,
                'last_sent_at' => now(),
            ]
        );

        return 'sent';
    }

    /** @return string ok|limit|unavailable */
    private function smsGate(User $user, string $number): string
    {
        $l = config('sms.limits');

        if (RateLimiter::tooManyAttempts('sms-global', $l['global_daily'])) {
            Log::critical('SMS: بلغنا الحد اليومي العام ('.$l['global_daily'].'). افحص إن كان هجوماً.');

            return 'unavailable';
        }

        $perKey = [
            'sms-number:'.$number => $l['per_number_daily'],
            'sms-user:'.$user->id => $l['per_user_daily'],
            'sms-ip:'.request()->ip() => $l['per_ip_daily'],
        ];

        foreach ($perKey as $k => $max) {
            if (RateLimiter::tooManyAttempts($k, $max)) {
                return 'limit';
            }
        }

        foreach (array_keys($perKey) as $k) {
            RateLimiter::hit($k, 86400);
        }
        RateLimiter::hit('sms-global', 86400);

        return 'ok';
    }

    private function deliverEmail(User $user, string $code): string
    {
        try {
            Mail::to($user->email)->send(new VerificationCodeMail($code));
        } catch (\Throwable $e) {
            report($e);

            return 'failed';
        }

        return 'sent';
    }

    private function deliverSms(User $user, string $number, string $code): string
    {
        $result = $this->sms->sendOtp(
            $number,
            $code,
            $user->name,
            'otp-'.$user->id.'-'.substr(sha1($code.$user->id.microtime()), 0, 16)
        );

        return match (true) {
            $result->ok => 'sent',
            $result->status === 'unavailable' => 'unavailable',
            default => 'failed',
        };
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

        if ($record->channel === 'sms') {
            $user->forceFill([
                'phone_verified_at' => now(),
                'phone_verified_number' => $record->destination,
            ])->save();
        } else {
            $user->markEmailAsVerified();
        }

        event(new Verified($user));
        $record->delete();

        return 'ok';
    }

    private function hash(string $code): string
    {
        return hash_hmac('sha256', $code, (string) config('app.key'));
    }
}