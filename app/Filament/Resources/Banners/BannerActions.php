<?php

namespace App\Filament\Resources\Banners;

use App\Models\Banner;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class BannerActions
{
    public static function approve(bool $backToList = false): Action
    {
        return Action::make('approve')
            ->label('قبول ونشر')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->visible(fn (Banner $record): bool => $record->status !== Banner::STATUS_APPROVED
                && filled($record->desktop_image)
                && filled($record->mobile_image))
            ->modalHeading('قبول البانر ونشره')
            ->modalDescription('تبدأ مدة العرض من لحظة القبول، ويظهر البانر فوراً بالصفحة الرئيسية.')
            ->modalSubmitActionLabel('قبول ونشر')
            ->fillForm(fn (Banner $record): array => ['duration_days' => $record->duration_days ?? 14])
            ->schema([
                TextInput::make('duration_days')
                    ->label('مدة العرض (يوم)')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(365)
                    ->required(),
            ])
            ->action(function (Banner $record, array $data, $livewire) use ($backToList): void {
                $days = (int) $data['duration_days'];

                $record->forceFill([
                    'status' => Banner::STATUS_APPROVED,
                    'rejection_reason' => null,
                    'duration_days' => $days,
                    'starts_at' => now(),
                    'ends_at' => now()->addDays($days),
                ])->save();

                $active = Banner::active()->count();
                $max = (int) config('souq.banner.max_active');

                $notification = Notification::make()->title('تمت الموافقة على البانر ونشره')->success();
                if ($active > $max) {
                    $notification->body("عدد البانرات الفعّالة الآن {$active}، والصفحة الرئيسية تعرض {$max} منها بالتناوب العشوائي.");
                }
                $notification->send();

                if ($backToList) {
                    $livewire->redirect(BannerResource::getUrl('index'));
                }
            });
    }

    public static function reject(bool $backToList = false): Action
    {
        return Action::make('reject')
            ->label('رفض')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->visible(fn (Banner $record): bool => $record->status !== Banner::STATUS_REJECTED)
            ->modalHeading('رفض البانر')
            ->modalDescription('سيظهر سبب الرفض للمعلن في حسابه، وسيُسحب البانر من الصفحة الرئيسية إن كان منشوراً.')
            ->modalSubmitActionLabel('تأكيد الرفض')
            ->schema([
                Textarea::make('reason')
                    ->label('سبب الرفض')
                    ->required()
                    ->maxLength(500)
                    ->rows(4),
            ])
            ->action(function (Banner $record, array $data, $livewire) use ($backToList): void {
                $record->forceFill([
                    'status' => Banner::STATUS_REJECTED,
                    'rejection_reason' => $data['reason'],
                    'starts_at' => null,
                    'ends_at' => null,
                ])->save();

                Notification::make()->title('تم رفض البانر وإرسال السبب للمعلن')->success()->send();

                if ($backToList) {
                    $livewire->redirect(BannerResource::getUrl('index'));
                }
            });
    }

    public static function contact(): Action
    {
        return Action::make('contact')
            ->label('واتساب الشركة')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->color('gray')
            ->url(fn (Banner $record): string => 'https://wa.me/'.ltrim($record->company->whatsapp, '+'))
            ->openUrlInNewTab();
    }
}