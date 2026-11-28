<?php

namespace App\Domain\Core\Chat\Http\Controllers\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Domain\Core\Chat\DTOs\MessageDTO;
use App\Domain\Core\Chat\Service\MessageService;
use App\Domain\Core\Chat\Http\Resources\V1\ChatResource;
use App\Domain\Core\Chat\Http\Requests\V1\StoreChatRequest;


class MessageController extends Controller
{


    public function __construct(private MessageService $chatService) {}


    public function getMessagesByChat(Request $request, $chat_id)
    {
        $request->merge(['chat_id' => $chat_id]);
        $request->validate(rules: [
            'chat_id' => 'required|integer|exists:chats,id',
        ]);
        $messages = $this->chatService->getChatMessages($request->chat_id);
        return responseSuccess(data: ChatResource::collection($messages), message: getLogicLang('messages_retrieved_successfully'), pagination: responsePagination($messages));
    }





    public function sendMessage(StoreChatRequest $request)
    {
        $data = $request->validated();
        $message = $this->chatService->sendMessage(MessageDTO::fromRequest($data));
        return responseSuccess(new ChatResource($message), getLogicLang('message_sent_successfully'));
    }
}
