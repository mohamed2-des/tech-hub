<?php

namespace App\Domain\Dashboard\Concerns;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Cache;

/**
 * A blue nav badge with the records created since the signed-in admin last opened this resource's
 * list (the last 24 hours before their first visit). The list page calls markSeen() on mount,
 * so opening it clears the badge. Each admin keeps their own count.
 */
trait HasNewRecordsBadge
{
    public static function getNavigationBadge(): ?string
    {
        $admin = Filament::auth()->user();
        if (! $admin) {
            return null;
        }

        $since = Cache::get(static::seenKey($admin->getKey())) ?? now()->subDay();
        $new = static::getModel()::where('created_at', '>', $since)->count();

        return $new > 0 ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('dashboard.new_since_last_visit');
    }

    public static function markSeen(): void
    {
        $admin = Filament::auth()->user();
        if ($admin) {
            Cache::forever(static::seenKey($admin->getKey()), now());
        }
    }

    protected static function seenKey(int|string $adminId): string
    {
        return 'dashboard:seen:'.class_basename(static::class).':'.$adminId;
    }
}
