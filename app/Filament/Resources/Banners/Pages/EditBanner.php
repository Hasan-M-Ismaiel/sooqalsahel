<?php

namespace App\Filament\Resources\Banners\Pages;

use App\Filament\Resources\Banners\BannerActions;
use App\Filament\Resources\Banners\BannerResource;
use App\Models\Banner;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBanner extends EditRecord
{
    protected static string $resource = BannerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->label('عرض'),
            BannerActions::contact(),
        ];
    }

    // forceFill لأنو حقول مثل الصور والتواريخ غير قابلة للتعبئة الجماعية بالموديل
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $hasImages = filled($data['desktop_image'] ?? null) && filled($data['mobile_image'] ?? null);

        // طلب "صمّموا لي": بعد رفع الصورتين ينتقل للمراجعة
        if ($record->status === Banner::STATUS_AWAITING_DESIGN && $hasImages) {
            $data['status'] = Banner::STATUS_PENDING;
        }

        $record->forceFill($data)->save();

        return $record;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('view', ['record' => $this->record]);
    }
}