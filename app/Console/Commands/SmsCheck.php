<?php

namespace App\Console\Commands;

use App\Support\PhoneNumber;
use Illuminate\Console\Command;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class SmsCheck extends Command
{
    protected $signature = 'sms:check
        {--to= : رقم جوّال سوري لإرسال رسالة تجريبية (يخصم وحدة)}
        {--sender= : اسم المرسل (sender_name)}
        {--sender-id= : رقم المرسل (sender_id)}
        {--template= : رقم القالب}
        {--v1 : استخدم /v1/send بدل /v2/send}';

    protected $description = 'فحص الاتصال بمزود الرسائل (قراءة فقط ما لم تمرّر --to)';

    public function handle(): int
    {
        $cfg = config('sms.msgplus');

        if (blank($cfg['api_key'])) {
            $this->error('MSGPLUS_API_KEY غير مضبوط بملف .env');

            return self::FAILURE;
        }

        $base = rtrim($cfg['base_url'], '/');
        $this->line("Base URL: {$base}");
        $this->line('وقت الجهاز: '.now()->toDateTimeString().'  |  timestamp: '.time());

        $this->show('GET /ping (بدون مصادقة)', Http::acceptJson()->timeout(15)->get($base.'/ping'));

        foreach (['/v1/balance', '/v1/senders', '/v1/templates'] as $path) {
            $this->show("GET {$path}", $this->client($cfg)->get($base.$path));
        }

        if ($to = $this->option('to')) {
            return $this->testSend($base, $cfg, $to);
        }

        $this->newLine();
        $this->comment('لرسالة تجريبية حقيقية: php artisan sms:check --to=09XXXXXXXX --sender=Msgplus');

        return self::SUCCESS;
    }

    private function testSend(string $base, array $cfg, string $to): int
    {
        $number = PhoneNumber::syrianMobile($to);
        if (! $number) {
            $this->error('الرقم لازم يكون جوّالاً سورياً.');

            return self::FAILURE;
        }

        $tokens = ['code' => '482913', 'name' => 'Test', 'app' => config('sms.otp_app_name')];
        $vars = [];
        foreach ($cfg['template_vars'] as $i => $token) {
            $vars['P'.($i + 1)] = (string) ($tokens[$token] ?? '');
        }

        $payload = [
            'numbers' => [$number],
            'template_id' => (int) ($this->option('template') ?: $cfg['template_id']),
            'vars' => $vars,
        ];

        $senderName = $this->option('sender') ?: $cfg['sender_name'];
        if ($this->option('sender-id')) {
            $payload['sender_id'] = (int) $this->option('sender-id');
        } elseif (filled($senderName)) {
            $payload['sender_name'] = $senderName;
        }

        $path = '/v1/send';
        if (! $this->option('v1')) {
            $path = '/v2/send';
            $payload = ['channel' => 'sms', 'idempotency_key' => 'check-'.time()] + $payload;
        }

        $this->newLine();
        $this->warn("إرسال رسالة حقيقية إلى {$number} (تخصم وحدة).");
        $this->line('Payload: '.json_encode($payload, JSON_UNESCAPED_UNICODE));

        $response = $this->client($cfg)
            ->withHeaders(['X-Timestamp' => (string) time()])
            ->asJson()
            ->post($base.$path, $payload);

        $this->show("POST {$path}", $response);

        return $response->successful() ? self::SUCCESS : self::FAILURE;
    }

    private function client(array $cfg): PendingRequest
    {
        return Http::withToken((string) $cfg['api_key'])->acceptJson()->timeout(15);
    }

    private function show(string $title, Response $response): void
    {
        $this->newLine();
        $this->info("{$title} → HTTP ".$response->status());
        $this->line(json_encode($response->json() ?? $response->body(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }
}