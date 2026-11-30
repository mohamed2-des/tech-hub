<?php

namespace App\Enums\RssFeed;

enum RssSyncStatusEnum: int
{
    case SUCCESS = 1;
    case FAILED = 2;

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
            self::SUCCESS => getLogicLang('rss_sync_success'),
            self::FAILED => getLogicLang('rss_sync_failed'),
        };
    }
}
