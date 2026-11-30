<?php

namespace App\Domain\Web\Newsletter\DTOs;

use App\Core\Interfaces\DTOInterface;

class NewsletterSubscriptionDTO implements DTOInterface
{
    public function __construct(
        public string $email,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            email: $data['email'],
        );
    }
}
