<?php

namespace App\Models\Article\Traits;

/**
 * Fills reading_minutes from the body when the admin leaves it empty.
 * RSS items have no body, so they keep it null.
 */
trait CalculatesReadingTime
{
    private const WORDS_PER_MINUTE = 200;

    public static function bootCalculatesReadingTime(): void
    {
        static::saving(function (self $article): void {
            if ($article->reading_minutes) {
                return;
            }

            $text = implode(' ', array_filter((array) $article->getTranslations('body')));
            if (trim($text) === '') {
                return;
            }

            $words = count(preg_split('/\s+/u', trim(strip_tags($text))) ?: []);
            $article->reading_minutes = max(1, (int) ceil($words / self::WORDS_PER_MINUTE));
        });
    }
}
