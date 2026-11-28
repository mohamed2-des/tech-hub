<?php
namespace App\Domain\Core\Auth\DTOs;

use App\Core\Interfaces\DTOInterface;


class LocationDTO implements DTOInterface
{
    public function __construct(
        public ?float $lat = null,
        public ?float $long = null,
        public ?string $location = null,
    ) {
    }


    public static function fromRequest(array $data): self
    {
        return new self(
            lat: $data['lat'] ?? null,
            long: $data['long'] ?? null,
            location: $data['location'] ?? null,  
        );
    }
}