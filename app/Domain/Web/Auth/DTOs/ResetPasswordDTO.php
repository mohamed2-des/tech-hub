<?php

namespace App\Domain\Web\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;

class ResetPasswordDTO implements DTOInterface
{
    public function __construct(
        public string $token,
        public string $email,
        public string $password,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            token: $data['token'],
            email: $data['email'],
            password: $data['password'],
        );
    }
}
