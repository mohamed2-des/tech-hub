<?php

namespace App\Domain\Core\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;
use Illuminate\Http\UploadedFile;

class UpdateProfileDTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?int $city_id = null,
        public ?UploadedFile $image = null,
        public ?array $works_photos = null,
    ) {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
            city_id: $data['city_id'] ?? null,
            image: $data['image'] ?? null,
            works_photos: $data['works_photos'] ?? null,
        );
    }
}


