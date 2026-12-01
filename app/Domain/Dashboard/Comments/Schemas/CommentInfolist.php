<?php

namespace App\Domain\Dashboard\Comments\Schemas;

use App\Enums\Comment\CommentReportReasonEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Models\Comment\Comment;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.comments.singular'))
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('body')
                            ->label(__('dashboard.comments.body'))
                            ->columnSpanFull(),
                        Grid::make(3)->schema([
                            TextEntry::make('author.name')
                                ->label(__('dashboard.comments.author'))
                                ->placeholder(__('dashboard.reader.deleted')),
                            TextEntry::make('article.slug')
                                ->label(__('dashboard.comments.article'))
                                ->formatStateUsing(fn (Comment $record) => $record->article?->getTranslation('title', app()->getLocale(), true)),
                            TextEntry::make('created_at')
                                ->label(__('dashboard.comments.created_at'))
                                ->dateTime(),
                            TextEntry::make('parent.body')
                                ->label(__('dashboard.comments.in_reply_to'))
                                ->limit(120)
                                ->placeholder('—'),
                            TextEntry::make('edited_at')
                                ->label(__('dashboard.comments.edited_at'))
                                ->dateTime()
                                ->placeholder('—'),
                            TextEntry::make('deleted_at')
                                ->label(__('dashboard.comments.removed_at'))
                                ->dateTime()
                                ->placeholder('—'),
                        ]),
                    ]),
                Section::make(__('dashboard.comment_reports.plural'))
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('reports')
                            ->hiddenLabel()
                            ->schema([
                                TextEntry::make('reason')
                                    ->label(__('dashboard.comment_reports.reason'))
                                    ->formatStateUsing(fn ($state) => CommentReportReasonEnum::fromValue((int) $state)->label())
                                    ->badge(),
                                TextEntry::make('status')
                                    ->label(__('dashboard.comment_reports.status'))
                                    ->formatStateUsing(fn ($state) => CommentReportStatusEnum::fromValue((int) $state)->label())
                                    ->badge()
                                    ->color(fn ($state) => CommentReportStatusEnum::fromValue((int) $state)->color()),
                                TextEntry::make('reporter.name')
                                    ->label(__('dashboard.comment_reports.reporter'))
                                    ->placeholder(__('dashboard.reader.deleted')),
                                TextEntry::make('note')
                                    ->label(__('dashboard.comment_reports.note'))
                                    ->placeholder('—'),
                            ])
                            ->columns(4)
                            ->placeholder(__('dashboard.comment_reports.none')),
                    ]),
            ]);
    }
}
