<?php

namespace App\Filament\Resources\Banners\Pages;

use App\Filament\Resources\Banners\BannerActions;
use App\Filament\Resources\Banners\BannerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBanner extends ViewRecord
{
    protected static string $resource = BannerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            BannerActions::contact(),
            EditAction::make()->label('تعديل / رفع التصميم'),
            BannerActions::approve(backToList: true),
            BannerActions::reject(backToList: true),
        ];
    }
}