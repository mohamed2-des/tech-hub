<?php
namespace App\Models\Message;


use App\Models\BaseModel;
use App\Models\User\User;
use App\Models\Chat\Chat;

class Message extends BaseModel
{

    protected $fillable = [
        'sender_id',
        'chat_id',
        'message',
        'is_sender',
    ];


    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chat_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }


    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }


}
