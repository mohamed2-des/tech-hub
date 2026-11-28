<?php
namespace App\Domain\Core\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;


class LoginDTO implements DTOInterface
{
    public function __construct(
        public ?string $phone = null,
        public ?int $otp = null,
        public ?string $fcm_token = null,
    ) {
    }


    public static function fromRequest(array $data): self
    {
        return new self(
            phone: $data['phone'] ?? null,
            otp: $data['otp'] ?? null,
            fcm_token: $data['fcm_token'] ?? null,
        );
    }
}
