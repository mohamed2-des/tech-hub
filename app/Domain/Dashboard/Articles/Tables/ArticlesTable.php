<?php

namespace App\Domain\Dashboard\Articles\Tables;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Shared\LangEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category', 'media']))
            ->columns([
                ImageColumn::make('cover_url')
                    ->label(__('dashboard.articles.cover'))
                    ->square(),

                TextColumn::make('title')
                    ->label(__('dashboard.articles.title'))
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where(fn (Builder $q) => $q
                        ->where('title->ar', 'like', "%{$search}%")
                        ->orWhere('title->en', 'like', "%{$search}%")))
                    ->weight('bold')
                    ->limit(60)
                    ->formatStateUsing(fn ($record) => $record->getTranslation('title', app()->getLocale(), true)),

                TextColumn::make('category.slug')
                    ->label(__('dashboard.articles.category'))
                    ->formatStateUsing(fn ($record) => $record->category?->getTranslation('name', app()->getLocale()))
                    ->badge()
                    ->color('info'),

                TextColumn::make('lang')
                    ->label(__('dashboard.articles.lang'))
                    ->formatStateUsing(fn ($state) => __('dashboard.lang_options.'.LangEnum::fromValue((int) $state)->toString()))
                    ->badge()
                    ->color('gray'),

                TextColumn::make('source')
                    ->label(__('dashboard.articles.source'))
                    ->formatStateUsing(fn ($state) => ArticleSourceEnum::fromValue((int) $state)->label())
                    ->description(fn ($record) => $record->source_name)
                    ->badge()
                    ->color(fn ($state) => (int) $state === ArticleSourceEnum::RSS->value ? 'warning' : 'success'),

                IconColumn::make('is_featured')
                    ->label(__('dashboard.articles.is_featured'))
                    ->boolean()
                    ->action(fn ($record) => $record->update(['is_featured' => ! $record->is_featured])),

                IconColumn::make('is_active')
                    ->label(__('dashboard.articles.is_active'))
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->action(fn ($record) => $record->update(['is_active' => ! $record->is_active])),

                TextColumn::make('published_at')
                    ->label(__('dashboard.articles.published_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('source')
                    ->label(__('dashboard.articles.source'))
                    ->options([
                        ArticleSourceEnum::MANUAL->value => ArticleSourceEnum::MANUAL->label(),
                        ArticleSourceEnum::RSS->value => ArticleSourceEnum::RSS->label(),
                    ]),
                SelectFilter::make('article_category_id')
                    ->label(__('dashboard.articles.category'))
                    ->relationship('category', 'slug')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale())),
                SelectFilter::make('lang')
                    ->label(__('dashboard.articles.lang'))
                    ->options([
                        LangEnum::ARABIC->value => __('dashboard.lang_options.ar'),
                        LangEnum::ENGLISH->value => __('dashboard.lang_options.en'),
                    ]),
                TernaryFilter::make('is_active')->label(__('dashboard.articles.is_active'))->native(false),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('show')
                        ->label(__('dashboard.articles.bulk_show'))
                        ->icon('heroicon-o-eye')
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => true]))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('hide')
                        ->label(__('dashboard.articles.bulk_hide'))
                        ->icon('heroicon-o-eye-slash')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['is_active' => false]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('published_at', 'desc');
    }
}
