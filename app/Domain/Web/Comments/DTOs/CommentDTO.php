<?php

namespace App\Domain\Web\Comments\DTOs;

use App\Core\Interfaces\DTOInterface;

class CommentDTO implements DTOInterface
{
    public function __construct(
        public string $body,
        public ?int $parentId = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            body: $data['body'],
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
        );
    }
}
