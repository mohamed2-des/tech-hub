<?php

namespace App\Models\LoyaltyPoint;

use App\Models\BaseModel;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class LoyaltyPoint extends Model
{
    // Type constants
    const TYPE_EARNING = 1;
    const TYPE_REDEMPTION = 2;

    protected $fillable = [
        'user_id',
        'pointable_type',
        'pointable_id',
        'points',
        'type',
        'notes',
    ];

    protected $casts = [
        'points' => 'integer',
        'type' => 'integer',
    ];

    /**
     * Get the user that owns the loyalty points
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the owning pointable model (Reservation, etc.)
     */
    public function pointable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get earning records that were redeemed by this redemption record (many-to-many)
     */
    public function redeemedEarnings(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            LoyaltyPoint::class,
            'loyalty_point_redemptions',
            'redemption_id',
            'earning_id'
        )->withPivot('points_redeemed')
          ->withTimestamps();
    }

    /**
     * Get redemption records that redeemed this earning record (many-to-many)
     */
    public function redemptions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            LoyaltyPoint::class,
            'loyalty_point_redemptions',
            'earning_id',
            'redemption_id'
        )->withPivot('points_redeemed')
          ->withTimestamps();
    }


    /**
     * Get type name
     */
    public function getTypeNameAttribute(): string
    {
        return match($this->type) {
            self::TYPE_EARNING => __('dashboard.loyalty_point.type_earning'),
            self::TYPE_REDEMPTION => __('dashboard.loyalty_point.type_redemption'),
            default => __('dashboard.loyalty_point.type_unknown')
        };
    }
}
