<?php

namespace App\Domain\Core\Chat\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'message' => $this->message,
            'sender_id' => $this->sender_id,
            'created_at' => $this->created_at,
            'image' => $this->media->first()?->getUrl() ?? "",
            'is_provider' => (int) $this->is_provider ?? 0,
        ];
    }
}
