<?php

namespace App\Models\LoyaltySetting;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoyaltySetting extends BaseModel
{
    use HasFactory;
 protected $fillable = [
        'points_per_amount',
        'amount_unit',
        'monery_per_points',
        'points_unit',
        'is_active',
    ];

    protected $casts = [
        'points_per_amount' => 'integer',
        'amount_unit' => 'decimal:2',
        'monery_per_points' => 'decimal:2',
        'points_unit' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active settings
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the currently active loyalty setting
     */
    public static function getActive(): ?self
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Boot the model
     */
    public static function boot()
    {
        parent::boot();

        // Ensure only one active record at a time
        static::saving(function ($setting) {
            if ($setting->is_active) {
                // Deactivate all other settings
                self::where('id', '!=', $setting->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }
        });
    }
}