<?php

namespace App\Enums\User;

enum RoleEnum: int
{
    case ADMIN = 0;
    case CLIENT = 1;
    case PROVIDER = 2;
   


    public static function fromValue(int $value): self
    {
        return match ($value) {
            0 => self::ADMIN,
            1 => self::CLIENT,
            2 => self::PROVIDER,
            default => throw new \InvalidArgumentException("Invalid role value"),
        };
    }

    public function toValue(): int
    {
        return $this->value;
    }

    public function toString(): string
    {
        return match ($this) {
            self::ADMIN => 'admin',
            self::CLIENT => 'client',
            self::PROVIDER => 'provider',
        };
    }
}
