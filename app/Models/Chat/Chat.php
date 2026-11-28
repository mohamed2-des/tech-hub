<?php
namespace App\Models\Chat;

use App\Models\BaseModel;
use App\Models\User\User;
use App\Models\Message\Message;

class Chat extends BaseModel
{

    protected $fillable = [
        'user_id',
        'provider_id',
        'reservationable_type',
        'reservationable_id',
        'is_banned',
        'banned_at',
        'locked'
    ];



    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }


    public function reservationable()
    {
        return $this->morphTo();
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'chat_id');
    }




}
