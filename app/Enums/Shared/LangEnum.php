<?php

namespace App\Enums\Shared;

enum LangEnum: int
{
    case ARABIC = 1;
    case ENGLISH  = 2;

    public static function fromValue(int $value): self
    {
        return match ($value) {
            1 => self::ARABIC,
            2 => self::ENGLISH,
            default => self::ENGLISH,
        };
    }

    public function toValue(): int
    {
        return $this->value;
    }

    public function toString(): string
    {
        return match ($this) {
            self::ARABIC => 'ar',
            self::ENGLISH => 'en',
        };
    }
}
