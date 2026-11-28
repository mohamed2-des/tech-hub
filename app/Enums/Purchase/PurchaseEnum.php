<?php

namespace App\Enums\Purchase;

enum PurchaseEnum: int
{
    case PENDING = 0; // قيد الانتظار
    case SUCCESS = 1; // نجاح
    case FAILED = 2; // فشل
    case REFUNDED = 3; // مسترد



    public static function fromValue(int $value): ?self
    {
        return self::from($value);
    }

    public function toString(): string
    {
        return match ($this) {
            self::REFUNDED => getLogicLang('refunded'),
            default => 'غير معروف',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function getKeys(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }

    public static function getKeyByValue(int $value): ?string
    {
        foreach (self::cases() as $case) {
            if ($case->value === $value) {
                return $case->name;
            }
        }
        return null;
    }

    public static function getValueByKey(string $key): ?int
    {
        foreach (self::cases() as $case) {
            if ($case->name === $key) {
                return $case->value;
            }
        }
        return null;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getValue(): int
    {
        return $this->value;
    }
}
