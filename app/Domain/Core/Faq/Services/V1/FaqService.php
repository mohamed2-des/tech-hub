<?php

namespace App\Domain\Core\Faq\Services\V1;

use App\Models\Faq\FaqRepository;

class FaqService
{
    public function __construct(
        private FaqRepository $faqRepository,
    ) {
    }

    public function getActiveFaqs()
    {
        return $this->faqRepository
            ->getByAttributes(['is_active' => true], 'order', 'asc');
    }
}

