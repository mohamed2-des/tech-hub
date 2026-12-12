<?php

namespace App\Domain\Dashboard\NewsletterSubscribers;

use App\Domain\Dashboard\Concerns\HasNewRecordsBadge;
use App\Domain\Dashboard\NewsletterSubscribers\Pages\ListNewsletterSubscribers;
use App\Domain\Dashboard\NewsletterSubscribers\Tables\NewsletterSubscribersTable;
use App\Models\NewsletterSubscriber\NewsletterSubscriber;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NewsletterSubscriberResource extends Resource
{
    use HasNewRecordsBadge;

    protected static ?string $model = NewsletterSubscriber::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelopeOpen;

    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.articles.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.newsletter_subscribers.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.newsletter_subscribers.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.newsletter_subscribers.plural');
    }

    public static function table(Table $table): Table
    {
        return NewsletterSubscribersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewsletterSubscribers::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // subscriptions come from the web newsletter form only
    }
}
