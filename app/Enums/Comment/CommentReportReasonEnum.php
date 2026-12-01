<?php

namespace App\Enums\Comment;

enum CommentReportReasonEnum: int
{
    case SPAM = 1;
    case ABUSE = 2;          // abuse or harassment
    case INAPPROPRIATE = 3;
    case MISLEADING = 4;
    case OTHER = 5;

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
            self::SPAM => getLogicLang('report_reason_spam'),
            self::ABUSE => getLogicLang('report_reason_abuse'),
            self::INAPPROPRIATE => getLogicLang('report_reason_inappropriate'),
            self::MISLEADING => getLogicLang('report_reason_misleading'),
            self::OTHER => getLogicLang('report_reason_other'),
        };
    }
}
