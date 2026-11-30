<?php

namespace App\Domain\Web\Auth\Http\Resources\V1;

use App\Domain\Web\Articles\Http\Resources\V1\ArticleCategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** The signed-in reader, as the web frontend sees them. */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified' => $this->hasVerifiedEmail(),
            'avatar' => $this->avatar_url,
            'lang' => (int) $this->lang,
            // Google-only accounts have no password until they set one through "forgot password"
            'has_password' => $this->password !== null,
            'interests' => ArticleCategoryResource::collection($this->whenLoaded('interests')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
