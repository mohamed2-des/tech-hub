<?php

namespace App\Domain\Web\Articles\Http\Resources\V1;

use App\Core\Helpers\ApiLabeledValue;
use App\Core\Helpers\ApiLocalizedValue;
use App\Enums\Article\ArticleSourceEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => ApiLocalizedValue::fromModel($this->resource, 'title'),
            'excerpt' => ApiLocalizedValue::fromModel($this->resource, 'excerpt'),
            'category' => $this->category ? new ArticleCategoryResource($this->category) : null,
            'source' => ApiLabeledValue::fromEnum(ArticleSourceEnum::fromValue((int) $this->source)),
            'source_name' => $this->source_name,
            'source_url' => $this->source_url,
            'cover' => $this->cover_url ?: null,
            'reading_minutes' => $this->reading_minutes,
            'is_featured' => (bool) $this->is_featured,
            'lang' => (int) $this->lang,
            'published_at' => ($this->published_at ?? $this->created_at)?->toIso8601String(),
            // Loaded by the withEngagementCounts() scope on every web query
            'likes_count' => (int) ($this->likes_count ?? 0),
            'comments_count' => (int) ($this->comments_count ?? 0),
            // The signed-in reader's state, loaded by withViewerFlags(); null for guests
            'viewer' => array_key_exists('viewer_liked', $this->resource->getAttributes())
                ? ['liked' => (bool) $this->viewer_liked, 'bookmarked' => (bool) $this->viewer_bookmarked]
                : null,
        ];
    }
}
