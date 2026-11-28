<?php

namespace App\Domain\Core\Banner\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'link' => $this->link,
            'auction_id' => $this->action_id,
            'image' => $this->getFirstMediaUrl('banner_image'),
        ];
    }
}
