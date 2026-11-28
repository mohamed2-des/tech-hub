<?php

namespace App\Domain\Core\Auth\DTOs;

use Illuminate\Http\UploadedFile;
use App\Core\Interfaces\DTOInterface;


class TechnicalRegisterDTO implements DTOInterface
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?int $city_id = null,
        public ?string $lat = null,
        public ?string $long = null,
        public ?string $location = null,
        public ?int $category_id = null,
        public ?int $experience = null,
        public ?string $bio = null,
        public ?string $fcm_token = null,
        public ?array $sub_categories = null,
        public ?UploadedFile $image = null,
        public ?UploadedFile $work_permit_photo = null,
        public ?UploadedFile $identity_photo = null,
        public ?array $works_photos = null,
        // Working days
        public ?DayDTO $saturday = null,
        public ?DayDTO $sunday = null,
        public ?DayDTO $monday = null,
        public ?DayDTO $tuesday = null,
        public ?DayDTO $wednesday = null,
        public ?DayDTO $thursday = null,
        public ?DayDTO $friday = null,
    ) {}


    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
            city_id: $data['city_id'] ?? null,
            lat: $data['lat'] ?? null,
            long: $data['long'] ?? null,
            location: $data['location'] ?? null,
            category_id: $data['category_id'] ?? null,
            experience: $data['experience'] ?? null,
            bio: $data['bio'] ?? null,
            fcm_token: $data['fcm_token'] ?? null,
            sub_categories: $data['sub_categories'] ?? null,
            image: $data['image'] ?? null,
            work_permit_photo: $data['work_permit_photo']  ?? null,
            identity_photo: $data['identity_photo'] ?? null,
            works_photos: $data['works_photos'] ?? null,
            saturday: DayDTO::fromRequest($data['saturday'] ?? null),
            sunday: DayDTO::fromRequest($data['sunday'] ?? null),
            monday: DayDTO::fromRequest($data['monday'] ?? null),
            tuesday: DayDTO::fromRequest($data['tuesday'] ?? null),
            wednesday: DayDTO::fromRequest($data['wednesday'] ?? null),
            thursday: DayDTO::fromRequest($data['thursday'] ?? null),
            friday: DayDTO::fromRequest($data['friday'] ?? null),
        );
    }
}
