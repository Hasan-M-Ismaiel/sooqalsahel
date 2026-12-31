<?php

namespace App\Services\Sms;

final class SmsResult
{
    private function __construct(
        public readonly bool $ok,
        public readonly string $status, // sent | failed | unavailable
        public readonly ?string $providerId = null,
    ) {
    }

    public static function sent(?string $id = null): self
    {
        return new self(true, 'sent', $id);
    }

    public static function failed(): self
    {
        return new self(false, 'failed');
    }

    public static function unavailable(): self
    {
        return new self(false, 'unavailable');
    }
}