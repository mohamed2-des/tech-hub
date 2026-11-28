<?php


namespace App\Domain\Core\Auth\Http\Resources\V1;

use App\Enums\User\RoleEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Domain\Core\Shared\Http\Resources\V1\UserResource;
use App\Domain\Core\Shared\Http\Resources\V1\TechnicalResource;

class LoginResource extends JsonResource
{

    public function toArray(Request $request)
    {
        $type = $this->type;
        $user = match ($type) {
            RoleEnum::CLIENT->value => new UserResource($this),
            default => null,
        };
        return [
            'user' => $user,
            'type' => $type,
            'token' => $this->token,
        ];
    }

}
