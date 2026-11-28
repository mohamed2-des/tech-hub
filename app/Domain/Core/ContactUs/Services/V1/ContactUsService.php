<?php

namespace App\Domain\Core\ContactUs\Services\V1;

use App\Models\ContactUs\ContactUsRepository;

class ContactUsService
{
    public function __construct(
        private ContactUsRepository $contactUsRepository,
    ) {
    }

    public function createContact(array $data)
    {
        return $this->contactUsRepository->create($data);
    }
}

