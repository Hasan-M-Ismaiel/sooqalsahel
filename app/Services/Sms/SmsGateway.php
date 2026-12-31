<?php

namespace App\Services\Sms;

interface SmsGateway
{
    public function sendOtp(string $number, string $code, string $name, string $idempotencyKey): SmsResult;
}