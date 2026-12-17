<?php

namespace App\Filament\Resources\Listings;

use App\Filament\Resources\Listings\Pages\ListListings;
use App\Filament\Resources\Listings\Pages\ViewListing;
use App\Models\Listing;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ListingResource extends Resource
{
    protected static ?string $model = Listing::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $modelLabel = 'إعلان';

    protected static ?string $pluralModelLabel = 'الإعلانات';

    protected static ?string $navigationLabel = 'الإعلانات';

    protected static ?string $recordTitleAttribute = 'title';

    public static function statusLabel(string $state): string
    {
        return match ($state) {
            Listing::STATUS_PENDING => 'قيد المراجعة',
            Listing::STATUS_APPROVED => 'منشور',
            Listing::STATUS_REJECTED => 'مرفوض',
            default => $state,
        };
    }

    public static function statusColor(string $state): string
    {
        return match ($state) {
            Listing::STATUS_PENDING => 'warning',
            Listing::STATUS_APPROVED => 'success',
            Listing::STATUS_REJECTED => 'danger',
            default => 'gray',
        };
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['images', 'user', 'category', 'region']);
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Listing::where('status', Listing::STATUS_PENDING)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string | array | null
    {
        return 'warning';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الإعلان')
                ->columns(2)
                ->schema([
                    TextEntry::make('title')->label('العنوان')->columnSpanFull(),
                    TextEntry::make('price')->label('السعر')
                        ->formatStateUsing(fn($state): string => number_format((int) $state) . ' ل.س'),
                    TextEntry::make('status')->label('الحالة')->badge()
                        ->formatStateUsing(fn(string $state): string => self::statusLabel($state))
                        ->color(fn(string $state): string => self::statusColor($state)),
                    TextEntry::make('category.name_ar')->label('التصنيف'),
                    TextEntry::make('region.name_ar')->label('المنطقة'),
                    TextEntry::make('is_featured')->label('إعلان مميز')->badge()
                        ->formatStateUsing(fn($state): string => $state ? 'نعم' : 'لا')
                        ->color(fn($state): string => $state ? 'warning' : 'gray'),
                    TextEntry::make('sold_at')->label('مباع / مغلق منذ')->dateTime('Y/m/d H:i')->placeholder('—'),
                    TextEntry::make('created_at')->label('تاريخ الإرسال')->dateTime('Y/m/d H:i'),
                    TextEntry::make('description')->label('الوصف')->columnSpanFull()
                        ->extraAttributes(['style' => 'white-space: pre-line']),
                    TextEntry::make('rejection_reason')->label('سبب الرفض السابق')->columnSpanFull()
                        ->visible(fn(Listing $record): bool => filled($record->rejection_reason)),
                ]),

            Section::make('الصور')
                ->schema([
                    ViewEntry::make('images_view')->hiddenLabel()
                        ->view('filament.listing-images')->columnSpanFull(),
                ]),

            Section::make('المعلن')
                ->columns(3)
                ->schema([
                    TextEntry::make('user.name')->label('الاسم'),
                    TextEntry::make('user.email')->label('البريد الإلكتروني'),
                    TextEntry::make('user.whatsapp')->label('واتساب')
                        ->url(fn(?string $state): ?string => $state ? 'https://wa.me/' . ltrim($state, '+') : null)
                        ->openUrlInNewTab(),
                ]),

            Section::make('الدفع')
                ->schema([
                    TextEntry::make('standard_fee')->label('الرسوم القياسية (نشر + تمييز إن وُجد)')
                        ->state(fn(Listing $record): string => number_format(
                            config('souq.listing_fee') + ($record->is_featured ? config('souq.featured_fee') : 0)
                        ) . ' ل.س'),
                    ViewEntry::make('receipt_view')->label('إشعار الدفع')
                        ->view('filament.listing-receipt'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover_url')->label('الصورة')->square(),
                TextColumn::make('title')->label('العنوان')->searchable()->limit(40),
                TextColumn::make('user.name')->label('المعلن')->searchable(),
                TextColumn::make('category.name_ar')->label('التصنيف'),
                TextColumn::make('region.name_ar')->label('المنطقة'),
                TextColumn::make('price')->label('السعر')->sortable()
                    ->formatStateUsing(fn($state): string => number_format((int) $state) . ' ل.س'),
                TextColumn::make('status')->label('الحالة')->badge()
                    ->formatStateUsing(fn(string $state): string => self::statusLabel($state))
                    ->color(fn(string $state): string => self::statusColor($state)),
                TextColumn::make('sold_at')->label('مباع / مغلق')->badge()->color('gray')
                    ->state(fn(Listing $record): ?string => $record->sold_at ? 'مباع / مغلق' : null),
                IconColumn::make('is_featured')->label('مميز')->boolean(),
                TextColumn::make('created_at')->label('تاريخ الإرسال')->dateTime('Y/m/d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('الحالة')
                    ->options([
                        Listing::STATUS_PENDING => 'قيد المراجعة',
                        Listing::STATUS_APPROVED => 'منشور',
                        Listing::STATUS_REJECTED => 'مرفوض',
                    ])
                    ->default(Listing::STATUS_PENDING),
                TernaryFilter::make('is_featured')->label('مميز'),
            ])
            ->recordActions([
                ViewAction::make()->label('مراجعة'),
                ListingActions::approve(),
                ListingActions::reject(),
                ActionGroup::make([
                    ListingActions::toggleSold(),
                    ListingActions::toggleFeatured(),
                    DeleteAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'asc')
            ->emptyStateHeading('لا توجد إعلانات مطابقة');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListListings::route('/'),
            'view' => ViewListing::route('/{record}'),
        ];
    }
}
