<?php

namespace App\Filament\Resources\Banners;

use App\Filament\Resources\Banners\Pages\EditBanner;
use App\Filament\Resources\Banners\Pages\ListBanners;
use App\Filament\Resources\Banners\Pages\ViewBanner;
use App\Models\Banner;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-photo';

    protected static ?string $modelLabel = 'بانر';

    protected static ?string $pluralModelLabel = 'بانرات الشركات';

    protected static ?string $navigationLabel = 'بانرات الشركات';

    protected static ?string $recordTitleAttribute = 'id';

    // الحالة الفعلية تشمل "منتهي" و"مجدول" المحسوبتين من التواريخ
    public static function effectiveStatus(Banner $banner): string
    {
        if ($banner->status === Banner::STATUS_APPROVED) {
            if ($banner->ends_at?->isPast()) {
                return 'expired';
            }
            if ($banner->starts_at?->isFuture()) {
                return 'scheduled';
            }
        }

        return $banner->status;
    }

    public static function statusLabel(string $state): string
    {
        return match ($state) {
            Banner::STATUS_AWAITING_DESIGN => 'بانتظار التصميم',
            Banner::STATUS_PENDING => 'قيد المراجعة',
            Banner::STATUS_APPROVED => 'منشور',
            Banner::STATUS_REJECTED => 'مرفوض',
            'expired' => 'منتهي',
            'scheduled' => 'مجدول',
            default => $state,
        };
    }

    public static function statusColor(string $state): string
    {
        return match ($state) {
            Banner::STATUS_AWAITING_DESIGN, 'scheduled' => 'info',
            Banner::STATUS_PENDING => 'warning',
            Banner::STATUS_APPROVED => 'success',
            Banner::STATUS_REJECTED => 'danger',
            default => 'gray',
        };
    }

    public static function modeLabel(string $state): string
    {
        return $state === Banner::MODE_SELF ? 'تصميم الشركة' : 'تصميم من فريقنا';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('company.user');
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Banner::whereIn('status', [Banner::STATUS_AWAITING_DESIGN, Banner::STATUS_PENDING])->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string | array | null
    {
        return 'warning';
    }

    private static function dimensionsRule(array $d): string
    {
        return "dimensions:min_width={$d['width']},min_height={$d['height']},ratio={$d['width']}/{$d['height']}";
    }

    public static function form(Schema $schema): Schema
    {
        $d = config('souq.banner.desktop');
        $m = config('souq.banner.mobile');

        return $schema->components([
            Section::make('التصاميم')
                ->description('الصورة تُقبل إذا كانت بنفس النسبة المطلوبة وبعرض لا يقل عن المقاس.')
                ->columns(2)
                ->schema([
                    FileUpload::make('desktop_image')
                        ->label("صورة الديسكتوب ({$d['width']}×{$d['height']})")
                        ->image()
                        ->disk('public')
                        ->directory('banners')
                        ->visibility('public')
                        ->maxSize(4096)
                        ->rules([self::dimensionsRule($d)]),
                    FileUpload::make('mobile_image')
                        ->label("صورة الموبايل ({$m['width']}×{$m['height']})")
                        ->image()
                        ->disk('public')
                        ->directory('banners')
                        ->visibility('public')
                        ->maxSize(4096)
                        ->rules([self::dimensionsRule($m)]),
                ]),

            Section::make('العرض')
                ->columns(2)
                ->schema([
                    TextInput::make('duration_days')->label('المدة (يوم)')->numeric()->minValue(1)->maxValue(365),
                    TextInput::make('link_url')->label('رابط النقر على البانر')->url()->maxLength(255),
                    DateTimePicker::make('starts_at')->label('بداية العرض'),
                    DateTimePicker::make('ends_at')->label('نهاية العرض'),
                ]),

            Section::make('طلب الشركة')
                ->visible(fn (?Banner $record): bool => filled($record?->brief))
                ->schema([
                    Textarea::make('brief')->label('وصف التصميم المطلوب')->rows(5)->disabled(),
                ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الطلب')
                ->columns(3)
                ->schema([
                    TextEntry::make('company.name')->label('الشركة'),
                    TextEntry::make('design_mode')->label('طريقة التصميم')->badge()->color('gray')
                        ->formatStateUsing(fn (string $state): string => self::modeLabel($state)),
                    TextEntry::make('status')->label('الحالة')->badge()
                        ->state(fn (Banner $record): string => self::effectiveStatus($record))
                        ->formatStateUsing(fn (string $state): string => self::statusLabel($state))
                        ->color(fn (string $state): string => self::statusColor($state)),
                    TextEntry::make('duration_days')->label('المدة')
                        ->formatStateUsing(fn ($state): string => $state ? $state.' يوم' : '—'),
                    TextEntry::make('starts_at')->label('بداية العرض')->dateTime('Y/m/d H:i')->placeholder('—'),
                    TextEntry::make('ends_at')->label('نهاية العرض')->dateTime('Y/m/d H:i')->placeholder('—'),
                    TextEntry::make('link_url')->label('رابط النقر')->placeholder('— (يفتح واتساب الشركة)')
                        ->url(fn (?string $state): ?string => $state)->openUrlInNewTab()->columnSpan(2),
                    TextEntry::make('created_at')->label('تاريخ الإرسال')->dateTime('Y/m/d H:i'),
                    TextEntry::make('brief')->label('وصف التصميم المطلوب')->columnSpanFull()
                        ->visible(fn (Banner $record): bool => filled($record->brief))
                        ->extraAttributes(['style' => 'white-space: pre-line']),
                    TextEntry::make('rejection_reason')->label('سبب الرفض السابق')->columnSpanFull()
                        ->visible(fn (Banner $record): bool => filled($record->rejection_reason)),
                ]),

            Section::make('الشركة')
                ->columns(3)
                ->schema([
                    TextEntry::make('company.name')->label('الاسم'),
                    TextEntry::make('company.whatsapp')->label('واتساب')
                        ->url(fn (?string $state): ?string => $state ? 'https://wa.me/'.ltrim($state, '+') : null)
                        ->openUrlInNewTab(),
                    TextEntry::make('company.website')->label('الموقع')->placeholder('—')
                        ->url(fn (?string $state): ?string => $state)->openUrlInNewTab(),
                    TextEntry::make('company.description')->label('الوصف')->placeholder('—')->columnSpanFull(),
                    TextEntry::make('company.user.name')->label('صاحب الحساب'),
                    TextEntry::make('company.user.email')->label('البريد الإلكتروني'),
                ]),

            Section::make('التصاميم')
                ->schema([
                    ViewEntry::make('banner_images_view')->hiddenLabel()
                        ->view('filament.banner-images')->columnSpanFull(),
                ]),

            Section::make('الدفع')
                ->visible(fn (Banner $record): bool => $record->design_mode === Banner::MODE_SELF)
                ->schema([
                    ViewEntry::make('banner_receipt_view')->label('إشعار الدفع')
                        ->view('filament.banner-receipt'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('desktop_url')->label('التصميم'),
                TextColumn::make('company.name')->label('الشركة')->searchable(),
                TextColumn::make('design_mode')->label('طريقة التصميم')->badge()->color('gray')
                    ->formatStateUsing(fn (string $state): string => self::modeLabel($state)),
                TextColumn::make('status')->label('الحالة')->badge()->sortable()
                    ->state(fn (Banner $record): string => self::effectiveStatus($record))
                    ->formatStateUsing(fn (string $state): string => self::statusLabel($state))
                    ->color(fn (string $state): string => self::statusColor($state)),
                TextColumn::make('duration_days')->label('المدة')
                    ->formatStateUsing(fn ($state): string => $state ? $state.' يوم' : '—'),
                TextColumn::make('ends_at')->label('ينتهي في')->dateTime('Y/m/d')->placeholder('—')->sortable(),
                TextColumn::make('created_at')->label('تاريخ الإرسال')->dateTime('Y/m/d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('الحالة')
                    ->multiple()
                    ->options([
                        Banner::STATUS_AWAITING_DESIGN => 'بانتظار التصميم',
                        Banner::STATUS_PENDING => 'قيد المراجعة',
                        Banner::STATUS_APPROVED => 'منشور',
                        Banner::STATUS_REJECTED => 'مرفوض',
                    ])
                    ->default([Banner::STATUS_AWAITING_DESIGN, Banner::STATUS_PENDING]),
            ])
            ->recordActions([
                ViewAction::make()->label('مراجعة'),
                BannerActions::approve(),
                BannerActions::reject(),
                ActionGroup::make([
                    EditAction::make()->label('تعديل / رفع التصميم'),
                    BannerActions::contact(),
                    DeleteAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'asc')
            ->emptyStateHeading('لا توجد بانرات مطابقة');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBanners::route('/'),
            'view' => ViewBanner::route('/{record}'),
            'edit' => EditBanner::route('/{record}/edit'),
        ];
    }
}