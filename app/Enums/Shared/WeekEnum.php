<?php

namespace App\Enums\Shared;

enum WeekEnum: int
{
    case SATURDAY = 1;
    case SUNDAY = 2;
    case MONDAY = 3;
    case TUESDAY = 4;
    case WEDNESDAY = 5;
    case THURSDAY = 6;
    case FRIDAY = 7;


    public static function fromName(string $name): self
    {
        return constant(self::class . '::' . strtoupper($name));
    }





    public static function getEnName(int $value): string
    {
        return match ($value) {
            self::SATURDAY->value => 'Saturday',
            self::SUNDAY->value => 'Sunday',
            self::MONDAY->value => 'Monday',
            self::TUESDAY->value => 'Tuesday',
            self::WEDNESDAY->value => 'Wednesday',
            self::THURSDAY->value => 'Thursday',
            self::FRIDAY->value => 'Friday',
            default => 'Unknown',
        };
    }



    public static function getArName(int $value): string
    {
        return match ($value) {
            self::SATURDAY->value => 'السبت',
            self::SUNDAY->value => 'الأحد',
            self::MONDAY->value => 'الإثنين',
            self::TUESDAY->value => 'الثلاثاء',
            self::WEDNESDAY->value => 'الأربعاء',
            self::THURSDAY->value => 'الخميس',
            self::FRIDAY->value => 'الجمعة',
            default => 'غير معروف',
        };
    }







}
