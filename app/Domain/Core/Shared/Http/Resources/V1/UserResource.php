<?php

namespace App\Domain\Core\Shared\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'city' => $this->whenLoaded('city') ? new CityResource($this->city) : null,
            'email' => $this->email,
            'phone' => $this->phone,
            'image' => $this->whenLoaded('media', function () {
                $media = $this->getFirstMediaUrl('profile');
                return $media ?: getDefaultImage('profile.jpg');
            }) ? getDefaultImage('profile.jpg') : null,
            'is_notify' => $this->is_notify,
            'lang' => $this->lang,
        ];
    }
}
