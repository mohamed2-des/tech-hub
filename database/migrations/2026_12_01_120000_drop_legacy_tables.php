<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Drops the tables of the rental template this backend started from (coupons, loyalty,
 * wallet, chat, purchases, zones, …) and their Shield permissions.
 *
 * down() is intentionally empty: the dropped data belonged to the old template and
 * cannot be rebuilt, and Tech News Hub has no code that uses those tables.
 * The `notifications` table stays: Filament's database notifications use it.
 */
return new class extends Migration
{
    private const TABLES = [
        'banners',
        'cancel_reasons',
        'messages',
        'chats',
        'coupon_usages',
        'coupons',
        'loyalty_point_redemptions',
        'loyalty_points',
        'loyalty_settings',
        'onboardings',
        'purchases',
        'ratings',
        'withdrawal_requests',
        'zones',
        'transfers',
        'transactions',
        'wallets',
    ];

    /** Shield permission subjects of the removed dashboard resources. */
    private const PERMISSION_SUBJECTS = [
        'Banner',
        'CancelReason',
        'Coupon',
        'CouponUsage',
        'LoyaltyPoint',
        'LoyaltySetting',
        'Onboarding',
        'WithdrawalRequest',
        'Zone',
        'Order',
        'Product',
        'Reservation',
        'Category',
        'SubCategory',
        'Model', // the old Notifications resource used the generic Model class
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (self::TABLES as $table) {
            Schema::dropIfExists($table);
        }
        Schema::enableForeignKeyConstraints();

        if (! Schema::hasTable('permissions')) {
            return;
        }

        $ids = DB::table('permissions')
            ->where(function ($query) {
                foreach (self::PERMISSION_SUBJECTS as $subject) {
                    $query->orWhere('name', 'like', "%:{$subject}");
                }
            })
            ->pluck('id');

        DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('model_has_permissions')->whereIn('permission_id', $ids)->delete();
        DB::table('permissions')->whereIn('id', $ids)->delete();
    }

    public function down(): void
    {
        // Irreversible on purpose: see the class comment.
    }
};
