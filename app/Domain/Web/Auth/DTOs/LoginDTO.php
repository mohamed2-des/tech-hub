<?php

namespace App\Domain\Web\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;

class LoginDTO implements DTOInterface
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            email: $data['email'],
            password: $data['password'],
        );
    }
}
