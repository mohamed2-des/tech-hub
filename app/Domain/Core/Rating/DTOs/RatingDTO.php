<?php
namespace App\Domain\Core\Rating\DTOs;

use App\Core\Interfaces\DTOInterface;


class RatingDTO implements DTOInterface
{
    public function __construct(
        public ?int $id = null,
        public ?int $rateable_id = null,
        public ?string $type = null,
        public ?int $rated_user_id = null,
        public ?int $rating = null,
        public ?string $comment = null,
    ) {
    }


    public static function fromRequest(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            rateable_id: $data['rateable_id'] ?? null,
            type: $data['type'] ?? null,
            rated_user_id: $data['rated_user_id'] ?? null,
            rating: $data['rating'] ?? null,
            comment: $data['comment'] ?? null,
        );
    }
}
