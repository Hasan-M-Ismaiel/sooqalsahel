<?php

namespace App\Filament\Widgets;

use App\Models\Listing;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $byStatus = Listing::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $newUsers = User::where('created_at', '>=', now()->subDays(7))->count();
        $featuredLive = Listing::published()->featured()->count();

        return [
            Stat::make('المستخدمون', User::count())
                ->description($newUsers.' جديد خلال 7 أيام')
                ->color('info'),
            Stat::make('إجمالي الإعلانات', $byStatus->sum())
                ->description('كل الحالات'),
            Stat::make('بانتظار المراجعة', $byStatus[Listing::STATUS_PENDING] ?? 0)
                ->description('تحتاج قراراً منك')
                ->color('warning'),
            Stat::make('إعلانات منشورة', $byStatus[Listing::STATUS_APPROVED] ?? 0)
                ->description($featuredLive.' منها مميزة')
                ->color('success'),
            Stat::make('إعلانات مرفوضة', $byStatus[Listing::STATUS_REJECTED] ?? 0)
                ->color('danger'),
        ];
    }
}