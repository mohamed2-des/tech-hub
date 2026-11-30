<?php

namespace App\Domain\Web\Articles\Http\Resources\V1;

use App\Core\Helpers\ApiLocalizedValue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => ApiLocalizedValue::fromModel($this->resource, 'name'),
        ];
    }
}
