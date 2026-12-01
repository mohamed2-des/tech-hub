<?php

namespace App\Enums\Comment;

enum CommentReportStatusEnum: int
{
    case PENDING = 1;
    case DISMISSED = 2;  // reviewed, the comment stays
    case REMOVED = 3;    // reviewed, the comment was removed

    public static function fromValue(int $value): self
    {
        return self::from($value);
    }

    public static function getValues(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }

    public function label(): string
    {
        return match ($this) {
            self::PENDING => getLogicLang('report_status_pending'),
            self::DISMISSED => getLogicLang('report_status_dismissed'),
            self::REMOVED => getLogicLang('report_status_removed'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::DISMISSED => 'gray',
            self::REMOVED => 'danger',
        };
    }
}
