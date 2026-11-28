<?php

namespace App\Core\Helpers;

use App\Models\User\User;
use Illuminate\Database\Eloquent\Builder;

class PhoneHelper
{
    /**
     * Accepted Saudi mobile formats (digits only):
     * - 5XXXXXXXX
     * - 05XXXXXXXX
     * - 9665XXXXXXXX
     * - 96605XXXXXXXX
     */
    public const SAUDI_MOBILE_REGEX = '/^(5\d{8}|05\d{8}|9665\d{8}|96605\d{8})$/';

    public static function digitsOnly(string $phone): string
    {
        return preg_replace('/\D+/', '', trim($phone)) ?? '';
    }

    public static function isValidSaudiMobile(string $phone): bool
    {
        return (bool) preg_match(self::SAUDI_MOBILE_REGEX, self::digitsOnly($phone));
    }

    /**
     * Normalize Saudi phone to 5XXXXXXXX (no leading 0 / 966).
     */
    public static function normalize(string $phone): string
    {
        $phone = self::digitsOnly($phone);

        if (str_starts_with($phone, '966')) {
            $phone = substr($phone, 3);
        }

        while (str_starts_with($phone, '0')) {
            $phone = substr($phone, 1);
        }

        return $phone;
    }

    /**
     * Format Saudi mobile for WhatsApp providers (9665XXXXXXXX).
     */
    public static function toInternational(string $phone): string
    {
        return '966'.self::normalize($phone);
    }

    /**
     * Display as country code + national number (e.g. 966551234567).
     */
    public static function formatForDisplay(?string $phone, ?string $countryCode = '966'): string
    {
        if (! filled($phone)) {
            return '—';
        }

        $code = filled($countryCode) ? ltrim((string) $countryCode, '+') : '966';

        return $code.self::normalize($phone);
    }

    /**
     * Local display form preferred in admin forms (05XXXXXXXX).
     */
    public static function formatForForm(?string $phone): ?string
    {
        if (! filled($phone)) {
            return $phone;
        }

        return '0'.self::normalize($phone);
    }

    /**
     * @return list<string>
     */
    public static function variants(string $phone): array
    {
        $normalized = self::normalize($phone);

        return array_values(array_unique([
            $normalized,
            '0'.$normalized,
            '966'.$normalized,
            '9660'.$normalized,
        ]));
    }

    public static function userQuery(bool $withTrashed = false): Builder
    {
        return $withTrashed ? User::withTrashed() : User::query();
    }

    public static function applyPhoneVariants(Builder $query, string $phone): Builder
    {
        return $query->whereIn('phone', self::variants($phone));
    }

    public static function applyPendingPhoneVariants(Builder $query, string $phone): Builder
    {
        return $query->whereIn('pending_phone', self::variants($phone));
    }

    public static function isTaken(string $phone, ?int $exceptUserId = null): bool
    {
        $query = self::userQuery()->where(function (Builder $q) use ($phone) {
            $q->whereIn('phone', self::variants($phone))
                ->orWhereIn('pending_phone', self::variants($phone));
        });

        if ($exceptUserId !== null) {
            $query->where('id', '!=', $exceptUserId);
        }

        return $query->exists();
    }

    public static function findUserByPhone(string $phone, bool $withTrashed = false): ?User
    {
        return self::applyPhoneVariants(self::userQuery($withTrashed), $phone)->first();
    }

    public static function activeUserExists(string $phone): bool
    {
        return self::applyPhoneVariants(
            self::userQuery()->whereNull('deleted_at'),
            $phone
        )->exists();
    }
}
