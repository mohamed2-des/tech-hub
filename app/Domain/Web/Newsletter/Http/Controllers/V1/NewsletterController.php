<?php

namespace App\Domain\Web\Newsletter\Http\Controllers\V1;

use App\Domain\Web\Newsletter\DTOs\NewsletterSubscriptionDTO;
use App\Domain\Web\Newsletter\Http\Requests\V1\SubscribeNewsletterRequest;
use App\Domain\Web\Newsletter\Services\V1\NewsletterService;
use App\Http\Controllers\Controller;

class NewsletterController extends Controller
{
    public function __construct(private NewsletterService $newsletterService) {}

    public function subscribe(SubscribeNewsletterRequest $request)
    {
        $this->newsletterService->subscribe(NewsletterSubscriptionDTO::fromRequest($request->validated()));

        return responseSuccess((object) [], getLogicLang('newsletter_subscribed'));
    }
}
