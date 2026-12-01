<?php

namespace App\Domain\Web\Comments\DTOs;

use App\Core\Interfaces\DTOInterface;

class ReportCommentDTO implements DTOInterface
{
    public function __construct(
        public int $reason,
        public ?string $note = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            reason: (int) $data['reason'],
            note: isset($data['note']) && trim($data['note']) !== '' ? trim($data['note']) : null,
        );
    }
}
