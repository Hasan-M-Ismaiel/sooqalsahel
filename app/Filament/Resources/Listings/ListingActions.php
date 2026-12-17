<?php

namespace App\Filament\Resources\Listings;

use App\Models\Listing;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class ListingActions
{
    public static function approve(bool $backToList = false): Action
    {
        return Action::make('approve')
            ->label('قبول ونشر')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->visible(fn(Listing $record): bool => $record->status !== Listing::STATUS_APPROVED)
            ->requiresConfirmation()
            ->modalHeading('قبول الإعلان ونشره؟')
            ->modalDescription('سيظهر الإعلان فوراً على الموقع للزوار.')
            ->action(function (Listing $record, $livewire) use ($backToList): void {
                $record->forceFill([
                    'status' => Listing::STATUS_APPROVED,
                    'rejection_reason' => null,
                    'published_at' => now(),
                ])->save();

                Notification::make()->title('تمت الموافقة على الإعلان ونشره')->success()->send();

                if ($backToList) {
                    $livewire->redirect(ListingResource::getUrl('index'));
                }
            });
    }

    public static function reject(bool $backToList = false): Action
    {
        return Action::make('reject')
            ->label('رفض')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->visible(fn(Listing $record): bool => $record->status !== Listing::STATUS_REJECTED)
            ->modalHeading('رفض الإعلان')
            ->modalDescription('سيظهر سبب الرفض للمعلن في حسابه، وسيتمكن من تعديل إعلانه وإعادة إرساله.')
            ->modalSubmitActionLabel('تأكيد الرفض')
            ->schema([
                Textarea::make('reason')
                    ->label('سبب الرفض')
                    ->required()
                    ->maxLength(500)
                    ->rows(4),
            ])
            ->action(function (Listing $record, array $data, $livewire) use ($backToList): void {
                $record->forceFill([
                    'status' => Listing::STATUS_REJECTED,
                    'rejection_reason' => $data['reason'],
                    'published_at' => null,
                ])->save();

                Notification::make()->title('تم رفض الإعلان وإرسال السبب للمعلن')->success()->send();

                if ($backToList) {
                    $livewire->redirect(ListingResource::getUrl('index'));
                }
            });
    }

    public static function toggleFeatured(bool $backToList = false): Action
    {
        return Action::make('toggleFeatured')
            ->label(fn(Listing $record): string => $record->is_featured ? 'إلغاء التمييز' : 'تمييز الإعلان')
            ->icon('heroicon-o-star')
            ->color('warning')
            ->requiresConfirmation()
            ->action(function (Listing $record, $livewire) use ($backToList): void {
                $record->forceFill(['is_featured' => ! $record->is_featured])->save();

                Notification::make()
                    ->title($record->is_featured ? 'تم تمييز الإعلان' : 'تم إلغاء تمييز الإعلان')
                    ->success()
                    ->send();

                if ($backToList) {
                    $livewire->redirect(ListingResource::getUrl('index'));
                }
            });
    }

    public static function toggleSold(bool $backToList = false): Action
    {
        return Action::make('toggleSold')
            ->label(fn(Listing $record): string => $record->sold_at ? 'إعادة كمتاح' : 'تحديد كمباع / مغلق')
            ->icon('heroicon-o-tag')
            ->color('gray')
            ->visible(fn(Listing $record): bool => $record->status === Listing::STATUS_APPROVED)
            ->requiresConfirmation()
            ->action(function (Listing $record, $livewire) use ($backToList): void {
                $record->forceFill(['sold_at' => $record->sold_at ? null : now()])->save();

                Notification::make()
                    ->title($record->sold_at ? 'تم تحديد الإعلان كمباع / مغلق' : 'عاد الإعلان متاحاً')
                    ->success()
                    ->send();

                if ($backToList) {
                    $livewire->redirect(ListingResource::getUrl('index'));
                }
            });
    }
}
