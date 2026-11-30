<?php

namespace App\Domain\Core\Shared\Services\V1;

use App\Models\City\CityRepository;
use App\Models\User\UserRepository;
use App\Settings\MediaSettings;

class SharedService
{
    public function __construct(
        private CityRepository $cityRepository,
        private UserRepository $userRepository,
    ) {}

    public function getCities()
    {
        return $this->cityRepository->adminIndex();
    }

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

    public function changeUserLanguage($user, $language)
    {
        $this->userRepository->adminUpdate($user, ['lang' => (int) $language]);

        return true;
    }

    private function localizedContent(string $key): string
    {
        $suffix = app()->getLocale() === 'ar' ? 'ar' : 'en';

        return setting('content', "{$key}_{$suffix}") ?? '';
    }
}
