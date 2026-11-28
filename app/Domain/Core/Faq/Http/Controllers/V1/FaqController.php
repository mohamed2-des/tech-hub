<?php

namespace App\Domain\Core\Faq\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Domain\Core\Faq\Services\V1\FaqService;
use App\Domain\Core\Faq\Http\Resources\V1\FaqResource;

class FaqController extends Controller
{
    public function __construct(private FaqService $faqService)
    {
    }

    public function index()
    {
        $faqs = $this->faqService->getActiveFaqs();
        if($faqs->isEmpty()){
            return responseSuccess([], getLogicLang('success'));
        }
        return responseSuccess(FaqResource::collection($faqs), getLogicLang('retrieve_success'));
    }
}

