<?php

namespace App\Domain\Dashboard\CommentReports;

use App\Domain\Dashboard\CommentReports\Pages\ListCommentReports;
use App\Domain\Dashboard\CommentReports\Tables\CommentReportsTable;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Models\CommentReport\CommentReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/** Readers' reports on comments, pending first; the nav badge counts what still needs review. */
class CommentReportResource extends Resource
{
    protected static ?string $model = CommentReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.comments.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.comment_reports.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.comment_reports.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.comment_reports.plural');
    }

    public static function getNavigationBadge(): ?string
    {
        $pending = static::getModel()::where('status', CommentReportStatusEnum::PENDING->value)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('dashboard.comment_reports.badge_tooltip');
    }

    public static function table(Table $table): Table
    {
        return CommentReportsTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommentReports::route('/'),
        ];
    }
}
