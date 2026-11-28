<?php

namespace App\Models\CancelReason;

use App\Models\BaseModel;
use App\Models\Reservation\Reservation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CancelReason extends BaseModel
{
    use HasFactory;

    protected $translatable = ['name'];

    protected $fillable = [
        'name',
        'is_active',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'cancel_reason_id');
    }
}

