<?php

namespace App\Models\Coupon;

use App\Models\BaseModel;
use App\Models\CouponUsage\CouponUsage;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends BaseModel
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'amount',
        'max_discount_amount',
        'start_date',
        'end_date',
        'total_usage_limit',
        'usage_limit_per_user',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Constants for coupon types
    const TYPE_PERCENTAGE = 1;
    const TYPE_FIXED_AMOUNT = 2;

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function getTypeNameAttribute(): string
    {
        return $this->type === self::TYPE_PERCENTAGE ? 'نسبة مئوية' : 'مبلغ ثابت';
    }

    public function getRemainingUsageAttribute(): ?int
    {
        if (!$this->total_usage_limit) {
            return null; // unlimited
        }
        return max(0, $this->total_usage_limit - $this->used_count);
    }


}