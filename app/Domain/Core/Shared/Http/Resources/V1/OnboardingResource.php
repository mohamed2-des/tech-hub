<?php

namespace App\Domain\Core\Shared\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OnboardingResource extends JsonResource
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
            'title' => $this->title, // Translatable handle by model
            'description' => $this->description, // Translatable handle by model
            'image' => $this->image_url,
        ];
    }
}
