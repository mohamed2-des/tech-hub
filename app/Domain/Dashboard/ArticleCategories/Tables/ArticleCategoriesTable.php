<?php

namespace App\Domain\Dashboard\ArticleCategories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ArticleCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withCount(['articles', 'feeds']))
            ->columns([
                TextColumn::make('name')
                    ->label(__('dashboard.article_categories.name'))
                    ->weight('bold')
                    ->formatStateUsing(fn ($record) => $record->getTranslation('name', app()->getLocale())),
                TextColumn::make('slug')
                    ->label(__('dashboard.article_categories.slug'))
                    ->searchable(),
                TextColumn::make('articles_count')
                    ->label(__('dashboard.article_categories.articles_count'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('feeds_count')
                    ->label(__('dashboard.article_categories.feeds_count'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('order')
                    ->label(__('dashboard.article_categories.order'))
                    ->sortable()
                    ->badge(),
                IconColumn::make('is_active')
                    ->label(__('dashboard.article_categories.is_active'))
                    ->boolean()
                    ->action(fn ($record) => $record->update(['is_active' => ! $record->is_active])),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn ($record): bool => $record->articles_count > 0 || $record->feeds_count > 0)
                    ->tooltip(fn ($record): ?string => $record->articles_count > 0 || $record->feeds_count > 0
                        ? __('dashboard.article_categories.delete_blocked')
                        : null),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function (Collection $records): void {
                            [$inUse, $deletable] = $records->partition(fn ($record) => $record->isInUse());
                            $deletable->each->delete();

                            if ($inUse->isNotEmpty()) {
                                Notification::make()
                                    ->warning()
                                    ->title(__('dashboard.article_categories.delete_blocked_some', ['count' => $inUse->count()]))
                                    ->send();
                            }
                        }),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }
}
