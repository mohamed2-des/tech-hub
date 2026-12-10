<?php

namespace App\Domain\Web\Articles\DTOs;

use App\Core\Interfaces\DTOInterface;

class ArticleFilterDTO implements DTOInterface
{
    public const SORTS = ['latest', 'popular'];

    public function __construct(
        public ?string $category = null,
        public ?string $search = null,
        public ?int $lang = null,
        public int $per_page = 12,
        public string $sort = 'latest',
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            category: $data['category'] ?? null,
            search: $data['search'] ?? null,
            lang: isset($data['lang']) ? (int) $data['lang'] : null,
            per_page: (int) ($data['per_page'] ?? 12),
            sort: $data['sort'] ?? 'latest',
        );
    }
}
