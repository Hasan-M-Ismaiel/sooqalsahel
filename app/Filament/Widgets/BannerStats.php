<?php

namespace App\Filament\Widgets;

use App\Models\Banner;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BannerStats extends BaseWidget
{
    protected function getStats(): array
    {
        $byStatus = Banner::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            Stat::make('طلبات تصميم', $byStatus[Banner::STATUS_AWAITING_DESIGN] ?? 0)
                ->description('تحتاج تواصل ورفع تصميم')
                ->color('info'),
            Stat::make('بانرات قيد المراجعة', $byStatus[Banner::STATUS_PENDING] ?? 0)
                ->description('تحتاج قراراً منك')
                ->color('warning'),
            Stat::make('بانرات فعّالة الآن', Banner::active()->count())
                ->description('من أصل '.($byStatus[Banner::STATUS_APPROVED] ?? 0).' منشورة')
                ->color('success'),
        ];
    }
}