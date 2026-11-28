<?php
namespace App\Models\ShiftTime;

use App\Models\BaseModel;
use App\Domains\Dashboard\Doctors\Model\Doctor;

class ShiftTime extends BaseModel
{
    protected $table = 'shift_times';

    protected $fillable = [
        'user_id',
        'from',
        'to',
        'day_week',
        'is_active',
    ];



}
