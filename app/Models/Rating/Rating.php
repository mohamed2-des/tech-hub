<?php
namespace App\Models\Rating;
use App\Models\BaseModel;
use App\Models\User\User;

class Rating extends BaseModel
{

    protected $fillable = [
        'user_id',
        'rated_user_id',
        'rating',
        'comment',
        'rateable_id',
        'rateable_type',
    ];



    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ratedUser()
    {
        return $this->belongsTo(User::class, 'rated_user_id');
    }


    public function ratable()
    {
        return $this->morphTo('rateable');
    }

}
