<?php
namespace App\Models\Message;

use App\Repositories\BaseRepository;

interface MessageRepository extends BaseRepository
{
    public function adminGetByChat($chat_id);
    public function adminCreate($data);
    public function adminDelete($model);

}
