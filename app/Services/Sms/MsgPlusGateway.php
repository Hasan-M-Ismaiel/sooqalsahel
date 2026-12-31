<?php

namespace App\Services\Sms;

use App\Support\PhoneNumber;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MsgPlusGateway implements SmsGateway
{
    public function sendOtp(string $number, string $code, string $name, string $idempotencyKey): SmsResult
    {
        $cfg = config('sms.msgplus');

        if (blank($cfg['api_key'])) {
            Log::critical('MsgPlus: المتغير MSGPLUS_API_KEY غير مضبوط.');

            return SmsResult::unavailable();
        }

        $tokens = [
            'code' => $code,
            'name' => Str::limit(trim($name), 15, ''),
            'app' => config('sms.otp_app_name'),
        ];

        $vars = [];
        foreach ($cfg['template_vars'] as $i => $token) {
            $vars['P' . ($i + 1)] = (string) ($tokens[$token] ?? '');
        }

        $payload = [
            'channel' => 'sms',
            'numbers' => [$number],
            'template_id' => $cfg['template_id'],
            'vars' => $vars,
            'idempotency_key' => $idempotencyKey,
        ];
        if (filled($cfg['sender_name'])) {
            $payload['sender_name'] = $cfg['sender_name'];
        }

        try {
            $response = $this->client(signed: true)->post('/v2/send', $payload);
        } catch (ConnectionException $e) {
            Log::error('MsgPlus: تعذّر الاتصال بالمزود.', ['message' => $e->getMessage()]);

            return SmsResult::failed();
        }

        $body = $response->json() ?? [];

        if ($response->successful() && ($body['success'] ?? false)) {
            return SmsResult::sent((string) ($body['sms_log_id'] ?? ''));
        }

        $http = $response->status();
        $apiCode = $body['code'] ?? null;
        $context = [
            'to' => PhoneNumber::mask($number),
            'http' => $http,
            'code' => $apiCode,
            'error' => $body['error'] ?? $body['message'] ?? null,
        ];

        // رصيد، اشتراك، مفتاح، IP، ساعة السيرفر: مشاكل بالإعدادات مو بالمستخدم
        if (in_array($http, [401, 403, 503], true) || in_array($apiCode, [
            'INSUFFICIENT_BALANCE',
            'NO_SUBSCRIPTION',
            'DAILY_QUOTA_EXCEEDED',
            'IP_BLOCKED',
            'TIMESTAMP_REQUIRED',
            'TIMESTAMP_OUT_OF_RANGE',
            'SYSTEM_OFFLINE',
        ], true)) {
            Log::critical('MsgPlus: رفض الإرسال، تحقق من الرصيد والإعدادات.', $context);

            return SmsResult::unavailable();
        }

        if ($http === 429 || $http >= 500 || $apiCode === 'TX_FAILED') {
            Log::warning('MsgPlus: فشل مؤقت.', $context);

            return SmsResult::failed();
        }

        Log::error('MsgPlus: رد غير متوقع.', $context + Arr::only($body, ['error', 'errors', 'missing', 'extra']));

        return SmsResult::failed();
    }

    /** @return array{balance:int, expires:?string, status:?string}|null */
    public function balance(): ?array
    {
        try {
            $response = $this->client()->get('/v1/balance');
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $data = $response->json('data') ?? [];

        return [
            'balance' => (int) ($data['balance_sms'] ?? 0),
            'expires' => $data['expire_date'] ?? null,
            'status' => $data['account_status'] ?? null,
        ];
    }

    private function client(bool $signed = false): PendingRequest
    {
        $cfg = config('sms.msgplus');

        $request = Http::baseUrl(rtrim($cfg['base_url'], '/'))
            ->withToken((string) $cfg['api_key'])
            ->acceptJson()
            ->asJson()
            ->timeout($cfg['timeout']);

        return $signed ? $request->withHeaders(['X-Timestamp' => (string) time()]) : $request;
    }
}
