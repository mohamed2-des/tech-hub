<?php

namespace App\Enums\User;

enum GenderEnum: int
{
    case UNKNOWN = 0;
    case MALE = 1;
    case FEMALE = 2;

    public static function fromValue(int $value): self
    {
        return match ($value) {
            0 => self::UNKNOWN,
            1 => self::MALE,
            2 => self::FEMALE,
            default => throw new \InvalidArgumentException("Invalid gender value"),
        };
    }


    public static function getValues(): array
    {
        return array_map(fn($gender) => $gender->value, self::cases());
    }

    public function toValue(): int
    {
        return $this->value;
    }

    public function toString(): string
    {
        return match ($this) {
            self::UNKNOWN => 'Unknown',
            self::MALE => 'Male',
            self::FEMALE => 'Female',
        };
    }
}
