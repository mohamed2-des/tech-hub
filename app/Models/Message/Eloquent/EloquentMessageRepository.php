<?php
namespace App\Models\Message\Eloquent;


use App\Models\Message\MessageRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentMessageRepository extends EloquentBaseRepository implements MessageRepository
{

    public function adminCreate($data)
    {
        return $this->create($data);
    }

    public function adminDelete($model)
    {
        return $this->delete($model);
    }

    public function adminGetByChat($chat_id)
    {
        return $this->model->where('chat_id', $chat_id)->orderBy('created_at', 'desc')->paginate(request()->get('per_page', 15));
    }

}
