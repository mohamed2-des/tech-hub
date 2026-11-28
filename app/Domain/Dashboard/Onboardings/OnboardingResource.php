<?php

namespace App\Domain\Dashboard\Onboardings;

use App\Domain\Dashboard\Onboardings\Pages\CreateOnboarding;
use App\Domain\Dashboard\Onboardings\Pages\EditOnboarding;
use App\Domain\Dashboard\Onboardings\Pages\ListOnboardings;
use App\Domain\Dashboard\Onboardings\Schemas\OnboardingForm;
use App\Domain\Dashboard\Onboardings\Tables\OnboardingsTable;
use App\Models\Onboarding\Onboarding;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OnboardingResource extends Resource
{
    protected static ?string $model = Onboarding::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title'; // يستخدم لعرض العنوان في صفحات التحرير والعرض

    // يمكنك إضافة خصائص أخرى مثل $navigationGroup إذا كنت تريد تنظيم الموارد في مجموعات



    public static function getNavigationLabel(): string
    {
        return __('dashboard.onboarding.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.onboarding.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.onboarding.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return OnboardingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OnboardingsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOnboardings::route('/'),
            'create' => CreateOnboarding::route('/create'),
            'edit' => EditOnboarding::route('/{record}/edit'),
        ];
    }
}

