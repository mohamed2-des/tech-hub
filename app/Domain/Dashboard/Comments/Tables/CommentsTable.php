<?php

namespace App\Domain\Dashboard\Comments\Tables;

use App\Domain\Dashboard\Moderation\CommentModerationService;
use App\Models\Comment\Comment;
use Filament\Actions\Action;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['author', 'article'])->withCount('pendingReports'))
            ->columns([
                TextColumn::make('body')
                    ->label(__('dashboard.comments.body'))
                    ->limit(90)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('author.name')
                    ->label(__('dashboard.comments.author'))
                    ->description(fn (Comment $record) => $record->author?->email)
                    ->placeholder(__('dashboard.reader.deleted')),
                TextColumn::make('article.slug')
                    ->label(__('dashboard.comments.article'))
                    ->formatStateUsing(fn (Comment $record) => $record->article?->getTranslation('title', app()->getLocale(), true))
                    ->limit(40),
                TextColumn::make('parent_id')
                    ->label(__('dashboard.comments.type'))
                    ->formatStateUsing(fn ($state) => $state ? __('dashboard.comments.reply') : __('dashboard.comments.comment'))
                    ->badge()
                    ->color('gray')
                    ->placeholder(__('dashboard.comments.comment')),
                TextColumn::make('pending_reports_count')
                    ->label(__('dashboard.comments.pending_reports'))
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'gray')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('dashboard.comments.created_at'))
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('reported')
                    ->label(__('dashboard.comments.only_reported'))
                    ->query(fn (Builder $query) => $query->whereHas('pendingReports')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                ...self::moderationActions(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /** Remove / dismiss reports / suspend the author / restore — used on the table and the view page. */
    public static function moderationActions(): array
    {
        $moderation = fn (): CommentModerationService => app(CommentModerationService::class);
        $adminId = fn (): ?int => auth('admin')->id();

        return [
            Action::make('remove')
                ->label(__('dashboard.comments.remove'))
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription(__('dashboard.comments.remove_confirm'))
                ->visible(fn (Comment $record) => ! $record->trashed())
                ->action(function (Comment $record) use ($moderation, $adminId) {
                    $moderation()->removeComment($record, $adminId());
                    Notification::make()->success()->title(__('dashboard.comments.removed'))->send();
                }),
            Action::make('dismissReports')
                ->label(__('dashboard.comments.dismiss_reports'))
                ->icon('heroicon-o-check')
                ->color('gray')
                ->visible(fn (Comment $record) => $record->pendingReports()->exists())
                ->action(function (Comment $record) use ($moderation, $adminId) {
                    $moderation()->dismissReports($record, $adminId());
                    Notification::make()->success()->title(__('dashboard.comments.reports_dismissed'))->send();
                }),
            Action::make('suspendAuthor')
                ->label(__('dashboard.comments.suspend_author'))
                ->icon('heroicon-o-no-symbol')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription(__('dashboard.comments.suspend_confirm'))
                ->visible(fn (Comment $record) => (bool) $record->author?->is_active && ! $record->author?->trashed())
                ->action(function (Comment $record) use ($moderation) {
                    $moderation()->suspendAuthor($record);
                    Notification::make()->success()->title(__('dashboard.comments.author_suspended'))->send();
                }),
            RestoreAction::make(),
        ];
    }
}
