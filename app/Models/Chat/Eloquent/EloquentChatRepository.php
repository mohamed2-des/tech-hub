<?php

namespace App\Models\Chat\Eloquent;


use App\Models\Chat\ChatRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentChatRepository extends EloquentBaseRepository implements ChatRepository
{




    public function adminShow($id)
    {
        return $this->model->with(['user', 'provider'])->find($id);
    }


    public function adminAll()
    {
        return $this->all()->get();
    }

    public function adminCreate($data)
    {
        return $this->model->updateOrCreate([
            'user_id' => $data['user_id'],
            'provider_id' => $data['provider_id'],
            'reservationable_id' => $data['reservationable_id'],
            'reservationable_type' => $data['reservationable_type'],
        ], [
            'is_banned' => $data['is_banned'] ?? 0,
            'banned_at' => $data['banned_at'] ?? null,
            'locked' => $data['locked'] ?? 0,
        ]);
    }


    public function adminDelete($model)
    {
        return $this->delete($model);
    }


    public function adminUnlock($id)
    {
        $chat = $this->find($id);
        if ($chat) {
            $chat->locked = 0;
            $chat->save();
            return $chat;
        }
        return null;
    }

    public function adminLock($id)
    {
        $chat = $this->find($id);
        if ($chat) {
            $chat->locked = 1;
            $chat->save();
            return $chat;
        }
        return null;
    }

    public function adminGetByReservation($reservation_id)
    {
        return $this->model->where('reservationable_id', $reservation_id)
            ->where('reservationable_type', 2) // 2 = Reservation from morph map
            ->first();
    }
}
