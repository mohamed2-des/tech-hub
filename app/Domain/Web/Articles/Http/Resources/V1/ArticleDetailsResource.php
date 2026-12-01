<?php

namespace App\Domain\Web\Articles\Http\Resources\V1;

use App\Core\Helpers\ApiLocalizedValue;
use Illuminate\Http\Request;

class ArticleDetailsResource extends ArticleResource
{
    /** @param array{liked: bool, bookmarked: bool}|null $viewer the signed-in reader's state; null for guests */
    public function __construct($article, private ?array $viewer = null)
    {
        parent::__construct($article);
    }

    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'body' => ApiLocalizedValue::fromModel($this->resource, 'body'),
            'viewer' => $this->viewer,
        ];
    }
}
