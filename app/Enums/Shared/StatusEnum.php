<?php

namespace App\Enums\Shared;

enum StatusEnum: int
{
    case WAIT_FOR_PAYMENT = 0;
    case PENDING = 1; // قيد الانتظار
    case ON_THE_WAY = 2; // في الطريق
    case RECEIVEING = 3; // جاري الاستلام
    case IN_DELIVERY = 4; // قيد التسليم او التنفيذ
    case DELIVERED = 5; //  تم
    case COMPLETED = 6; // مكتمل
    case CANCELLED = 7; // ملغى
    case EXPIRED = 8; // منقضي



    public static function fromValue(int $value): ?self
    {
        return self::from($value);
    }

    public function toString(): string
    {
        return match ($this) {
            self::PENDING => 'تم الطلب',
            self::ON_THE_WAY => 'جاري التوجيه',
            self::RECEIVEING => 'جاري الاستلام',
            self::IN_DELIVERY => 'جاري التسليم',
            self::DELIVERED => 'تم التسليم',
            self::COMPLETED => 'مكتمل',
            self::CANCELLED => 'ملغى',
            self::EXPIRED => 'منقضي',
            self::WAIT_FOR_PAYMENT => 'في انتظار الدفع',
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
