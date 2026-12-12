<?php

namespace App\Domain\Core\ContactUs\Services\V1;

use App\Domain\Core\Notifications\Services\V1\AdminNotificationService;
use App\Models\ContactUs\ContactUs;
use App\Models\ContactUs\ContactUsRepository;
use Illuminate\Support\Str;

class ContactUsService
{
    public function __construct(
        private ContactUsRepository $contactUsRepository,
    ) {}

    public function createContact(array $data)
    {
        $contact = $this->contactUsRepository->create($data);

        // Filament bell for admins who can read contact messages, with a link to this one
        AdminNotificationService::notify(
            title: getLogicLang('admin_new_contact_title'),
            body: getLogicLang('admin_new_contact_body', [
                'name' => $contact->name,
                'subject' => $contact->subject ?: Str::limit($contact->message, 60),
            ]),
            actionUrl: url('/admin/contact-us/'.$contact->id),
            model: ContactUs::class,
        );

        return $contact;
    }
}
