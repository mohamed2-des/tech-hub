<?php

namespace App\Domain\Web\Account\DTOs;

use App\Core\Interfaces\DTOInterface;
use Illuminate\Http\UploadedFile;

class UpdateProfileDTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?int $lang = null,
        public ?UploadedFile $avatar = null,
        public bool $removeAvatar = false,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            lang: isset($data['lang']) ? (int) $data['lang'] : null,
            avatar: $data['avatar'] ?? null,
            removeAvatar: (bool) ($data['remove_avatar'] ?? false),
        );
    }
}
