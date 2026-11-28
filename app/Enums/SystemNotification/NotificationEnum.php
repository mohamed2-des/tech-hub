<?php

namespace App\Enums\SystemNotification;

enum NotificationEnum: int
{
    case NEW_RESERVATION = 1;
    case NEW_ORDER = 2;
    case STATUS_CHANGED = 3;
    case NEW_MESSAGE = 4;
    case RESERVATION_AUTO_CANCELLED = 5;
    case RESERVATION_ACCEPTED = 6;
    case RESERVATION_PAYMENT_TIMEOUT = 7;
    case RESERVATION_REJECTED = 8;

    case RESERVATION_CANCELLED = 9;
    case RESERVATION_PAID = 10;
    case NEW_INTERNAL_RESERVATION = 11;
    case NEW_EXTERNAL_RESERVATION = 12;
    case RESERVATION_CONFIRM_START = 13;
    case RESERVATION_ON_THE_WAY = 14;
    case RESERVATION_STARTED = 15;
    case RESERVATION_AUTO_EXTENDED = 16;
    case RESERVATION_DELIVERED = 17;
    case RESERVATION_AUTO_COMPLETED = 18;
    case RESERVATION_EXTENSION_PAYMENT_TIMEOUT = 19;
    case DELIVERY_CONFIRMED = 20;
    case RESERVATION_AUTO_EXTENDED_PROVIDER = 21;
    case RESERVATION_AUTO_COMPLETED_PROVIDER = 22;
    case EXTENSION_REQUESTED = 23;
    case EXTENSION_PAID = 24;
    case EXTENSION_ACCEPTED = 25;
    case EXTENSION_REJECTED = 26;
    case RESERVATION_AUTO_CANCELLED_PROVIDER = 27;
    case NEW_COUPON = 28;

    public static function fromValue(int $value): self
    {
        return match ($value) {
            1 => self::NEW_RESERVATION,
            2 => self::NEW_ORDER,
            3 => self::STATUS_CHANGED,
            4 => self::NEW_MESSAGE,
            5 => self::RESERVATION_AUTO_CANCELLED,
            6 => self::RESERVATION_ACCEPTED,
            7 => self::RESERVATION_PAYMENT_TIMEOUT,
            8 => self::RESERVATION_REJECTED,
            9 => self::RESERVATION_CANCELLED,
            10 => self::RESERVATION_PAID,
            11 => self::NEW_INTERNAL_RESERVATION,
            12 => self::NEW_EXTERNAL_RESERVATION,
            13 => self::RESERVATION_CONFIRM_START,
            14 => self::RESERVATION_ON_THE_WAY,
            15 => self::RESERVATION_STARTED,
            16 => self::RESERVATION_AUTO_EXTENDED,
            17 => self::RESERVATION_DELIVERED,
            18 => self::RESERVATION_AUTO_COMPLETED,
            19 => self::RESERVATION_EXTENSION_PAYMENT_TIMEOUT,
            20 => self::DELIVERY_CONFIRMED,
            21 => self::RESERVATION_AUTO_EXTENDED_PROVIDER,
            22 => self::RESERVATION_AUTO_COMPLETED_PROVIDER,
            23 => self::EXTENSION_REQUESTED,
            24 => self::EXTENSION_PAID,
            25 => self::EXTENSION_ACCEPTED,
            26 => self::EXTENSION_REJECTED,
            27 => self::RESERVATION_AUTO_CANCELLED_PROVIDER,
            28 => self::NEW_COUPON,
            default => throw new \InvalidArgumentException("Invalid notification type value: $value"),
        };
    }

    public function toValue(): int
    {
        return $this->value;
    }
}
