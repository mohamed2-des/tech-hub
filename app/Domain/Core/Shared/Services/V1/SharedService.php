<?php

namespace App\Domain\Core\Shared\Services\V1;

use App\Models\City\CityRepository;
use App\Models\User\UserRepository;
use App\Enums\Purchase\PaymentMethodEnum;
use App\Notifications\SystemNotification;
use App\Settings\Settings\MediaSettings;
use App\Models\Onboarding\OnboardingRepository;
use Illuminate\Notifications\DatabaseNotification;

class SharedService
{
    public function __construct(
        private CityRepository $cityRepository,
        private UserRepository $userRepository,
        private OnboardingRepository $onboardingReopository,
    ) {}


    public function getCities()
    {
        return $this->cityRepository->adminIndex();
    }
    public function getOnboardings($type)
    {
        return $this->onboardingReopository->getActiveOnboardings($type);
    }

    public function getMedia()
    {
        return app(MediaSettings::class)->toArray();
    }

    public function getPercentagePolicy(): string
    {
        $locale = app()->getLocale();
        $key = $locale === 'ar' ? 'percentage_policy_ar' : 'percentage_policy_en';
        return setting('general', $key) ?? '';
    }


    public function getPrivacyPolicy()
    {
        $locale = app()->getLocale();
        $key = $locale === 'ar' ? 'privacy_ar' : 'privacy_en';
        return setting('content', $key) ?? '';
    }

    public function getTermsAndConditions()
    {
        $locale = app()->getLocale();
        $key = $locale === 'ar' ? 'terms_ar' : 'terms_en';
        return setting('content', $key) ?? '';
    }

    public function getAboutUs()
    {
        $locale = app()->getLocale();
        $key = $locale === 'ar' ? 'about_us_ar' : 'about_us_en';
        return setting('content', $key) ?? '';
    }

    public function getPaymentMethods()
    {
         return collect(PaymentMethodEnum::cases())
        ->map(fn (PaymentMethodEnum $method) => [
            'id'    => $method->toValue(),
            'name'  => $method->toString(),
            'image' => $method->toImage(),
        ])
        ->values()
        ->toArray();
    }

    public function getNotificationsForUser($user)
    {
        $locale = SystemNotification::resolveLocaleFromLang($user->lang ?? 1);

        return $user->notifications()
            ->latest()
            ->get()
            ->map(function (DatabaseNotification $notification) use ($locale) {
                $data = $notification->data;
                $title = $data['title'] ?? [];
                $body = $data['body'] ?? [];

                $titleLocalized = is_array($title)
                    ? ($title[$locale] ?? $title['ar'] ?? $title['en'] ?? '')
                    : (string) $title;
                $bodyLocalized = is_array($body)
                    ? ($body[$locale] ?? $body['ar'] ?? $body['en'] ?? '')
                    : (string) $body;

                return [
                    'id' => $notification->id,
                    'title' => $titleLocalized,
                    'body' => $bodyLocalized,
                    'type' => $data['type'] ?? null,
                    'read_at' => $notification->read_at,
                    'is_read' => $notification->read_at !== null,
                    'created_at' => $notification->created_at,
                ];
            });
    }

    public function markAsRead($user)
    {
        $user->unreadNotifications->markAsRead();
    }




    public function changeNotificationStatus()
    {
        $user = auth()->user();
        $newStatus = $user->is_notify ? 0 : 1; // Toggle status
        $this->userRepository->adminUpdate($user, ['is_notify' => $newStatus]);
    }

    public function changeUserLanguage($user, $language)
    {
        $langValue = (int) $language;
        $this->userRepository->adminUpdate($user, ['lang' => $langValue]);
        return true;
    }

}
