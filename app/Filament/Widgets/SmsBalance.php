<?php

namespace App\Filament\Widgets;

use App\Services\Sms\MsgPlusGateway;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class SmsBalance extends BaseWidget
{
    public static function canView(): bool
    {
        return config('sms.driver') === 'msgplus';
    }

    protected function getStats(): array
    {
        $data = Cache::remember('msgplus-balance', 600, fn () => (new MsgPlusGateway())->balance());

        if (! $data) {
            return [
                Stat::make('رصيد الرسائل النصية', 'غير متاح')
                    ->description('تعذّر الاتصال بالمزود')
                    ->color('gray'),
            ];
        }

        $color = $data['balance'] < 100 ? 'danger' : ($data['balance'] < 300 ? 'warning' : 'success');

        return [
            Stat::make('رصيد الرسائل النصية', number_format($data['balance']))
                ->description('ينتهي الاشتراك: '.($data['expires'] ?? '—'))
                ->color($color),
        ];
    }
}