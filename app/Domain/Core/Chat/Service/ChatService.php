<?php
namespace App\Domain\Core\Chat\Service;

use App\Models\Chat\ChatRepository;



class ChatService
{

    public function __construct(
        private ChatRepository $chatRepository,
    ) {
    }


    public function createChat($reservation)
    {
        // Use reservationable_type from object if provided (for morph map integers), otherwise use get_class()
        $reservationableType = isset($reservation->reservationable_type) 
            ? $reservation->reservationable_type 
            : get_class($reservation);

        return $this->chatRepository->adminCreate([
            'user_id' => $reservation->user_id,
            'provider_id' => $reservation->provider_id,
            'reservationable_id' => $reservation->id,
            'reservationable_type' => $reservationableType,
            'is_banned' => 0,
            'banned_at' => null,
            'locked' => 0,
        ]);
    }



    
}

