<?php

namespace App\Filament\Resources\Companies;

use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\Pages\ViewCompany;
use App\Models\Company;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $modelLabel = 'شركة';

    protected static ?string $pluralModelLabel = 'الشركات';

    protected static ?string $navigationLabel = 'الشركات';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('user');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الشركة')
                ->columns(3)
                ->schema([
                    TextEntry::make('name')->label('الاسم'),
                    TextEntry::make('whatsapp')->label('واتساب')
                        ->url(fn (?string $state): ?string => $state ? 'https://wa.me/'.ltrim($state, '+') : null)
                        ->openUrlInNewTab(),
                    TextEntry::make('website')->label('الموقع')->placeholder('—')
                        ->url(fn (?string $state): ?string => $state)->openUrlInNewTab(),
                    TextEntry::make('description')->label('الوصف')->placeholder('—')->columnSpanFull(),
                    TextEntry::make('user.name')->label('صاحب الحساب'),
                    TextEntry::make('user.email')->label('البريد الإلكتروني'),
                    TextEntry::make('banners_total')->label('عدد البانرات')
                        ->state(fn (Company $record): int => $record->banners()->count()),
                    TextEntry::make('created_at')->label('تاريخ الإضافة')->dateTime('Y/m/d H:i'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_url')->label('الشعار')->circular(),
                TextColumn::make('name')->label('الاسم')->searchable(),
                TextColumn::make('user.name')->label('صاحب الحساب')->searchable(),
                TextColumn::make('whatsapp')->label('واتساب'),
                TextColumn::make('banners_count')->label('البانرات')->counts('banners'),
                TextColumn::make('created_at')->label('تاريخ الإضافة')->dateTime('Y/m/d')->sortable(),
            ])
            ->recordActions([
                ViewAction::make()->label('عرض'),
                DeleteAction::make()
                    ->modalDescription('ستُحذف كل بانرات هذه الشركة وصورها نهائياً.'),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('لا توجد شركات بعد');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompanies::route('/'),
            'view' => ViewCompany::route('/{record}'),
        ];
    }
}