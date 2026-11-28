<?php

namespace App\Domain\Dashboard\FAQs;

use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\Faq\Faq;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use App\Domain\Dashboard\FAQs\Pages\EditFaq;
use App\Domain\Dashboard\FAQs\Pages\ViewFaq;
use App\Domain\Dashboard\FAQs\Pages\ListFaqs;
use App\Domain\Dashboard\FAQs\Pages\CreateFaq;
use App\Domain\Dashboard\FAQs\Schemas\FaqForm;
use App\Domain\Dashboard\FAQs\Tables\FaqsTable;
use App\Domain\Dashboard\FAQs\Schemas\FaqInfolist;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static ?string $recordTitleAttribute = 'question';

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.faq.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.faq.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.faq.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.faq.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return FaqForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FaqInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FaqsTable::configure($table);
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
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'view' => ViewFaq::route('/{record}'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}

