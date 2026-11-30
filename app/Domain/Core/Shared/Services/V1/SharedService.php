<?php

namespace App\Domain\Core\Shared\Services\V1;

use App\Settings\MediaSettings;

class SharedService
{
    public function getMedia()
    {
        return app(MediaSettings::class)->toArray();
    }

    public function getPrivacyPolicy()
    {
        return $this->localizedContent('privacy');
    }

    public function getTermsAndConditions()
    {
        return $this->localizedContent('terms');
    }

    public function getAboutUs()
    {
        return $this->localizedContent('about_us');
    }

    private function localizedContent(string $key): string
    {
        $suffix = app()->getLocale() === 'ar' ? 'ar' : 'en';

        return setting('content', "{$key}_{$suffix}") ?? '';
    }
}
