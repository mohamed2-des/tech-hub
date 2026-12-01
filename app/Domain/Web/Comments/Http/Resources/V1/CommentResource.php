<?php

namespace App\Domain\Web\Comments\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A comment as the reader sees it. A deleted comment kept for its replies has no body
 * or author; `can` tells the signed-in viewer which actions to offer.
 */
class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $viewer = $request->user('sanctum');
        $deleted = $this->trashed();
        $own = $viewer !== null && $viewer->id === $this->user_id;
        $author = $this->author;

        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'body' => $deleted ? null : $this->body,
            'is_deleted' => $deleted,
            'author' => $deleted ? null : [
                'id' => $author?->id,
                // A reader who deleted their account shows as "deleted reader"
                'name' => $author && ! $author->trashed() ? $author->name : null,
                'avatar' => $author && ! $author->trashed() ? $author->avatar_url : null,
            ],
            'edited' => $this->edited_at !== null,
            'created_at' => $this->created_at?->toIso8601String(),
            'can' => [
                'edit' => $own && ! $deleted,
                'delete' => $own && ! $deleted,
                'report' => $viewer !== null && ! $own && ! $deleted,
            ],
            'replies_count' => $this->when(! $this->isReply(), fn () => (int) ($this->replies_count ?? $this->replies->count())),
            'replies' => self::collection($this->whenLoaded('replies')),
        ];
    }
}
