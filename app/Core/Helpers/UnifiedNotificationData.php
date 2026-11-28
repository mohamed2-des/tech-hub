<?php

namespace App\Core\Helpers;

/**
 * Single notification `data` shape for list API + FCM.
 * Missing or empty keys become null (API) / empty string (FCM).
 */
class UnifiedNotificationData
{
    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return [
            'employee_id',
            'source',
            'status',
            'created_count',
            'task_id',
            'from_status',
            'to_status',
            'reason',
            'due_reminder_minutes',
            'is_morning_message',
            'amount',
        ];
    }

    /**
     * @param  array<string, mixed>|null  $data
     * @return array<string, mixed>
     */
    public static function normalize(?array $data): array
    {
        $data ??= [];
        $normalized = [];

        foreach (self::keys() as $key) {
            $value = $data[$key] ?? null;
            $normalized[$key] = self::isEmpty($value) ? null : $value;
        }

        return $normalized;
    }

    /**
     * FCM data map requires string values; null → "".
     *
     * @param  array<string, mixed>|null  $data
     * @return array<string, string>
     */
    public static function forFcm(?array $data): array
    {
        $normalized = self::normalize($data);
        $payload = [];

        foreach ($normalized as $key => $value) {
            $payload[$key] = $value === null ? '' : (string) $value;
        }

        return $payload;
    }

    private static function isEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }
}
