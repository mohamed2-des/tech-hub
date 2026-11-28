<?php
namespace App\Domain\Core\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;


class RegisterDTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?int $city_id = null,
        public ?string $fcm_token = null,
        public ?string $image = null,
    ) {
    }


    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
            city_id: $data['city_id'] ?? null,
            fcm_token: $data['fcm_token'] ?? null,
            image: $data['image'] ?? null,
        );
    }
}
