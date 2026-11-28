<?php

namespace App\Domain\Core\Chat\Service;

use App\Events\MessageSent;
use App\Enums\User\RoleEnum;
use Illuminate\Support\Facades\DB;
use App\Models\Chat\ChatRepository;
use App\Enums\SystemNotification\NotificationEnum;
use App\Domain\Core\Chat\DTOs\MessageDTO;
use App\Models\Message\MessageRepository;
use App\Domain\Core\Chat\Http\Resources\V1\ChatResource;
use App\Domain\Core\Notifications\Services\V1\NotificationService;



class MessageService
{

    public function __construct(
        private ChatRepository $chatRepository,
        private MessageRepository $messageRepository,
        private NotificationService $notificationService,
    ) {}

    public function getChatMessages($chat_id)
    {
        return $this->messageRepository->adminGetByChat($chat_id);
    }

    public function checkChatLocked($chat_id)
    {
        $chat = $this->chatRepository->find($chat_id);
        if ($chat && $chat->locked) {
            return true;
        }
        return false;
    }

    public function sendMessage(MessageDTO $data)
    {
        DB::beginTransaction();
        $user = auth()->user();
        if ($user->type == RoleEnum::CLIENT->value) {
            $is_provider = 0;
        } else {
            $is_provider = 1;
        }
        $chat = $this->chatRepository->adminShow($data->chat_id);
        if ($chat->locked) {
            throw new \Exception(getLogicLang('chat_is_locked'));
        }

        $message = $this->messageRepository->adminCreate([
            'chat_id' => $chat->id,
            'sender_id' => $user->id,
            'message' => $data->message,
            'is_provider' => $is_provider,
        ]);
        if ($data->file) {
            $message->addMedia($data->file)->toMediaCollection('chat_file');
        }
        $message->load('chat', 'media');
        DB::commit();
        $messageSend = new ChatResource($message);
        broadcast(new MessageSent($chat->id, $messageSend))->toOthers();
        //send notification
        // $this->notificationService->getBasedOnTypeAndNotify(
        //     NotificationEnum::NEW_MESSAGE->value,
        //     $this->getUserFcmBasedOnRole($is_provider, $chat)
        // );
        return $message;
    }

    public function getUserFcmBasedOnRole($is_provider, $chat)
    {
        if ($is_provider) {
            $provider = $chat->provider;
            return $provider;
        } else {
            $client = $chat->user;
            return $client;
        }
    }
}
