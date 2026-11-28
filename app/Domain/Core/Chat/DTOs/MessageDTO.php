<?php
namespace App\Domain\Core\Chat\DTOs;

use App\Core\Interfaces\DTOInterface;
use Illuminate\Http\UploadedFile;


class MessageDTO implements DTOInterface
{
    public function __construct(
        public ?int $chat_id = null,
        public ?string $message = null,
        public ?UploadedFile $file = null,
    ) {}


    public static function fromRequest(array $data): self
    {
        return new self(
            chat_id: $data['chat_id'] ?? null,
            message: $data['message'] ?? null,
            file: $data['file'] ?? null,
        );
    }
}
