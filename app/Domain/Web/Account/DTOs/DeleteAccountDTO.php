<?php

namespace App\Domain\Web\Account\DTOs;

use App\Core\Interfaces\DTOInterface;

/** Proof the reader means it: their password, or their email for Google-only accounts. */
class DeleteAccountDTO implements DTOInterface
{
    public function __construct(
        public ?string $password = null,
        public ?string $confirmEmail = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            password: $data['password'] ?? null,
            confirmEmail: isset($data['confirm_email']) ? mb_strtolower(trim($data['confirm_email'])) : null,
        );
    }
}
