<?php

namespace App\Domain\Web\Articles\DTOs;

use App\Core\Interfaces\DTOInterface;

class ArticleFilterDTO implements DTOInterface
{
    public function __construct(
        public ?string $category = null,
        public ?string $search = null,
        public int $per_page = 12,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            category: $data['category'] ?? null,
            search: $data['search'] ?? null,
            per_page: (int) ($data['per_page'] ?? 12),
        );
    }
}
