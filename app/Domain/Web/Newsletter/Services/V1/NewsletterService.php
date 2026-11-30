<?php

namespace App\Domain\Web\Newsletter\Services\V1;

use App\Domain\Web\Newsletter\DTOs\NewsletterSubscriptionDTO;
use App\Enums\Shared\LangEnum;
use App\Models\NewsletterSubscriber\NewsletterSubscriberRepository;

class NewsletterService
{
    public function __construct(private NewsletterSubscriberRepository $subscriberRepository) {}

    public function subscribe(NewsletterSubscriptionDTO $data)
    {
        // Remember the language the visitor subscribed in, for future issues
        $lang = app()->getLocale() === 'en' ? LangEnum::ENGLISH : LangEnum::ARABIC;

        return $this->subscriberRepository->adminCreate([
            'email' => $data->email,
            'lang' => $lang->value,
            'is_active' => true,
        ]);
    }
}
