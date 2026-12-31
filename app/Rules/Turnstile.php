<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Turnstile implements ValidationRule
{
    public static function enabled(): bool
    {
        return (bool) config('turnstile.enabled')
            && filled(config('turnstile.site_key'))
            && filled(config('turnstile.secret_key'));
    }

    /** قواعد الحقل: فاضية إذا الميزة مطفأة */
    public static function rules(): array
    {
        return self::enabled() ? ['bail', 'required', 'string', 'max:2048', new self] : [];
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $response = Http::asForm()
                ->timeout((int) config('turnstile.timeout'))
                ->post(config('turnstile.verify_url'), [
                    'secret' => config('turnstile.secret_key'),
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (ConnectionException $e) {
            Log::error('Turnstile: تعذّر الاتصال بـ Cloudflare.', ['message' => $e->getMessage()]);
            $fail(__('تعذّر إكمال التحقق الأمني حالياً، حاول مرة أخرى بعد قليل.'));

            return;
        }

        if ($response->json('success') === true) {
            return;
        }

        $codes = (array) $response->json('error-codes', []);
        if (array_intersect($codes, ['missing-input-secret', 'invalid-input-secret'])) {
            Log::critical('Turnstile: المفتاح السري غير صحيح.', ['codes' => $codes]);
        }

        $fail(__('فشل التحقق الأمني، أعد تحميل الصفحة وحاول مرة أخرى.'));
    }
}