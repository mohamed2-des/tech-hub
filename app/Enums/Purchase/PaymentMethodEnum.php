<?php

namespace App\Enums\Purchase;

enum PaymentMethodEnum: int
{
    case PAY_WHEN_ARRIVE = 1;
    case WALLET = 2;
    case APPLE_PAY = 3;
    case MASTER_CARD = 4;
    // case VISA = 5;

    public static function fromValue(int $value): self
    {
        return match ($value) {
            1 => self::PAY_WHEN_ARRIVE,
            2 => self::WALLET,
            3 => self::APPLE_PAY,   
            4 => self::MASTER_CARD,
            // 5 => self::VISA,
            default => throw new \InvalidArgumentException("Invalid payment method value: $value"),
        };
    }

    public function toValue(): int
    {
        return $this->value;
    }


    public function toString(): string
    {
        return match ($this) {
            self::PAY_WHEN_ARRIVE => getLogicLang('pay_when_arrive'),
            self::WALLET => getLogicLang('wallet'),
            self::APPLE_PAY => getLogicLang('apple_pay'),
            self::MASTER_CARD => getLogicLang('master_card'),
            // self::VISA => getLogicLang('visa'),
        };
    }


    public function toImage(): string
    {
        return match ($this) {
            self::PAY_WHEN_ARRIVE => asset('default/payment/cash.png'),
            self::WALLET => asset('default/payment/wallet.png'),
            self::APPLE_PAY => asset('default/payment/apple-pay.png'),
            self::MASTER_CARD => asset('default/payment/master-card.png'),
            // self::VISA => asset('default/payment/visa.png'),
        };
    }
}
