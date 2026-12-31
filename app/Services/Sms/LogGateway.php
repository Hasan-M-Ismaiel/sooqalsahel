<?php

namespace App\Services\Sms;

use App\Support\PhoneNumber;
use Illuminate\Support\Facades\Log;

class LogGateway implements SmsGateway
{
    public function sendOtp(string $number, string $code, string $name, string $idempotencyKey): SmsResult
    {
        if (app()->isProduction()) {
            Log::critical('SMS_DRIVER=log مفعّل بالإنتاج: لن تُرسل أي رسالة.');

            return SmsResult::unavailable();
        }

        Log::info('SMS OTP (log driver) إلى '.PhoneNumber::mask($number).': '.$code);

        return SmsResult::sent('log');
    }
}