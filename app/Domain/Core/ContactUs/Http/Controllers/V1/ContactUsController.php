<?php

namespace App\Domain\Core\ContactUs\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Domain\Core\ContactUs\Services\V1\ContactUsService;
use App\Domain\Core\ContactUs\Http\Requests\V1\StoreContactUsRequest;

class ContactUsController extends Controller
{
    public function __construct(private ContactUsService $contactUsService)
    {
    }

    public function store(StoreContactUsRequest $request)
    {
        $contact = $this->contactUsService->createContact($request->validated());
        return responseSuccess([], getLogicLang('contact_submitted_successfully'));
    }
}

