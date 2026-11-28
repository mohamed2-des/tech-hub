<?php

namespace App\Models\Purchase;

use App\Models\BaseModel;
use App\Models\User\User;
use App\Models\Coupon\Coupon;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Purchase extends BaseModel
{
    use HasFactory;

    protected bool $withGenerateCode = true;
    protected $codeFormat = [
        'prefix' => 'PUR-',
        'start' => 1,
        'digits' => 6,
        'end' => "#",
    ];

    protected $fillable = [
        'user_id',
        'coupon_id',
        'coupon_code',
        'purchase_date',
        'purchasable_type',
        'purchasable_id',
        'code',
        'status',
        'total_amount',
        'via',
        'sub_total',
        'discount',
        'taxable_amount',
        'tax_amount',
        'tax_rate',
        'commission_rate',
        'commission_amount',
        'provider_net_amount',
    ];

    // Relationships

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function purchasable()
    {
        return $this->morphTo();
    }



    protected $guarded = [];


    protected $hidden = [
        // Add hidden fields here
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // Add your casts here
        ];
    }
}
