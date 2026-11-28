<?php

namespace App\Domain\Core\LoyaltyPoint\DTOs;

class LoyaltyPointDTO
{
    public function __construct(
        // Add your DTO properties here
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            // Map array data to constructor parameters
        );
    }

    public function toArray(): array
    {
        return [
            // Convert DTO to array
        ];
    }
}
