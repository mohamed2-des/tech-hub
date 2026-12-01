<?php

namespace App\Domain\Dashboard\CommentReports\Tables;

use App\Domain\Dashboard\Comments\CommentResource;
use App\Domain\Dashboard\Moderation\CommentModerationService;
use App\Enums\Comment\CommentReportReasonEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Models\CommentReport\CommentReport;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CommentReportsTable
{
    public static function configure(Table $table): Table
    {
        $moderation = fn (): CommentModerationService => app(CommentModerationService::class);
        $adminId = fn (): ?int => auth('admin')->id();
        $pending = fn (CommentReport $record): bool => $record->status === CommentReportStatusEnum::PENDING->value;

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['comment.author', 'reporter']))
            ->columns([
                TextColumn::make('status')
                    ->label(__('dashboard.comment_reports.status'))
                    ->formatStateUsing(fn ($state) => CommentReportStatusEnum::fromValue((int) $state)->label())
                    ->badge()
                    ->color(fn ($state) => CommentReportStatusEnum::fromValue((int) $state)->color()),
                TextColumn::make('reason')
                    ->label(__('dashboard.comment_reports.reason'))
                    ->formatStateUsing(fn ($state) => CommentReportReasonEnum::fromValue((int) $state)->label())
                    ->description(fn (CommentReport $record) => $record->note),
                TextColumn::make('comment.body')
                    ->label(__('dashboard.comment_reports.comment'))
                    ->limit(90)
                    ->wrap()
                    ->url(fn (CommentReport $record) => CommentResource::getUrl('view', ['record' => $record->comment_id])),
                TextColumn::make('comment.author.name')
                    ->label(__('dashboard.comment_reports.comment_author'))
                    ->placeholder(__('dashboard.reader.deleted')),
                TextColumn::make('reporter.name')
                    ->label(__('dashboard.comment_reports.reporter'))
                    ->placeholder(__('dashboard.reader.deleted')),
                TextColumn::make('created_at')
                    ->label(__('dashboard.comment_reports.reported_at'))
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('dashboard.comment_reports.status'))
                    ->options(collect(CommentReportStatusEnum::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all())
                    ->default(CommentReportStatusEnum::PENDING->value),
                SelectFilter::make('reason')
                    ->label(__('dashboard.comment_reports.reason'))
                    ->options(collect(CommentReportReasonEnum::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->all()),
            ])
            ->recordActions([
                Action::make('removeComment')
                    ->label(__('dashboard.comments.remove'))
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription(__('dashboard.comments.remove_confirm'))
                    ->visible($pending)
                    ->action(function (CommentReport $record) use ($moderation, $adminId) {
                        $moderation()->removeComment($record->comment, $adminId());
                        Notification::make()->success()->title(__('dashboard.comments.removed'))->send();
                    }),
                Action::make('dismiss')
                    ->label(__('dashboard.comment_reports.dismiss'))
                    ->icon('heroicon-o-check')
                    ->color('gray')
                    ->visible($pending)
                    ->action(function (CommentReport $record) use ($moderation, $adminId) {
                        $moderation()->dismissReports($record->comment, $adminId());
                        Notification::make()->success()->title(__('dashboard.comments.reports_dismissed'))->send();
                    }),
                Action::make('suspendAuthor')
                    ->label(__('dashboard.comments.suspend_author'))
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription(__('dashboard.comments.suspend_confirm'))
                    ->visible(fn (CommentReport $record) => (bool) $record->comment?->author?->is_active && ! $record->comment?->author?->trashed())
                    ->action(function (CommentReport $record) use ($moderation) {
                        $moderation()->suspendAuthor($record->comment);
                        Notification::make()->success()->title(__('dashboard.comments.author_suspended'))->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('dismissSelected')
                        ->label(__('dashboard.comment_reports.dismiss'))
                        ->icon('heroicon-o-check')
                        ->action(function (Collection $records) use ($moderation, $adminId) {
                            $records->filter(fn (CommentReport $r) => $r->status === CommentReportStatusEnum::PENDING->value)
                                ->each(fn (CommentReport $r) => $moderation()->dismissReports($r->comment, $adminId()));
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
