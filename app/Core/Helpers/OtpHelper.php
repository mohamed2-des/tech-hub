<?php

namespace App\Core\Helpers;

use Carbon\Carbon;

class OtpHelper
{
    public const TTL_SECONDS = 60;

    public static function expireAt(?Carbon $from = null): Carbon
    {
        return ($from ?? now())->copy()->addSeconds(self::TTL_SECONDS);
    }

    public static function remainingSeconds(mixed $otpExpireAt): int
    {
        if (! $otpExpireAt) {
            return 0;
        }

        $expireAt = $otpExpireAt instanceof Carbon
            ? $otpExpireAt
            : Carbon::parse($otpExpireAt);

        return max(0, $expireAt->getTimestamp() - now()->getTimestamp());
    }

    public static function isActive(mixed $otpExpireAt): bool
    {
        return self::remainingSeconds($otpExpireAt) > 0;
    }
}
