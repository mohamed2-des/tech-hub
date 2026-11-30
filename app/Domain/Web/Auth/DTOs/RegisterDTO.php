<?php

namespace App\Domain\Web\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;

class RegisterDTO implements DTOInterface
{
    /** @param int[] $interests */
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public array $interests = [],
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
            interests: array_map('intval', $data['interests'] ?? []),
        );
    }
}
