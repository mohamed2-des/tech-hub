<?php

namespace App\Domain\Core\Faq\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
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
            'question' => $this->getTranslation('question', app()->getLocale()),
            'answer' => $this->getTranslation('answer', app()->getLocale()),
            'order' => $this->order,
        ];
    }
}

