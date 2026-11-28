<?php

namespace App\Domain\Core\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;

class DayDTO implements DTOInterface
{
    public function __construct(
        public ?string $from = null,
        public ?string $to = null,
        public ?int $is_active = null,
    ) {}

    public static function fromRequest(?array $data): ?self
    {
        if (!$data) {
            return null;
        }

        return new self(
            from: $data['from'] ?? null,
            to: $data['to'] ?? null,
            is_active: isset($data['is_active']) ? (int)$data['is_active'] : null
        );
    }
}
