<?php

namespace App\Domain\Web\Auth\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** A new session: the reader plus their Bearer token. `is_new` is true right after signing up. */
class AuthSessionResource extends JsonResource
{
    public function __construct($user, private string $token, private bool $isNew = false)
    {
        parent::__construct($user);
    }

    public function toArray(Request $request): array
    {
        return [
            'user' => new UserResource($this->resource),
            'token' => $this->token,
            'is_new' => $this->isNew,
        ];
    }
}
