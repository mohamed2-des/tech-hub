<?php

namespace App\Enums\Article;

enum ArticleSourceEnum: int
{
    case MANUAL = 1; // written by the team in the dashboard
    case RSS = 2;    // imported from an RSS feed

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
            self::MANUAL => getLogicLang('article_source_manual'),
            self::RSS => getLogicLang('article_source_rss'),
        };
    }
}
