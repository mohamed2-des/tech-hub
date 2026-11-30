<?php

namespace App\Domain\Web\Articles\Http\Resources\V1;

use App\Core\Helpers\ApiLocalizedValue;
use Illuminate\Http\Request;

class ArticleDetailsResource extends ArticleResource
{
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'body' => ApiLocalizedValue::fromModel($this->resource, 'body'),
        ];
    }
}
