<?php

namespace App\Domain\Web\Auth\Services\V1;

use App\Enums\Shared\LangEnum;
use App\Models\User\User;
use App\Models\User\UserRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Throwable;

/**
 * Google sign-in for readers.
 *
 * The browser goes to Google and back to the API callback, which finds or creates the reader
 * and hands the frontend a short-lived single-use code. The frontend exchanges that code for
 * a token, so the token itself never travels in a URL.
 */
class GoogleAuthService
{
    private const CODE_TTL_SECONDS = 60;

    private const CODE_LENGTH = 48;

    public function __construct(
        private UserRepository $userRepository,
        private AuthService $authService,
    ) {}

    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    /** Handles Google's callback and returns where to send the browser on the frontend. */
    public function callbackRedirectUrl(): string
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (Throwable $e) {
            Log::warning('Google sign-in failed', ['error' => $e->getMessage()]);

            return $this->frontendUrl(['error' => 'google_failed']);
        }

        $email = mb_strtolower((string) $googleUser->getEmail());
        if ($email === '') {
            return $this->frontendUrl(['error' => 'google_no_email']);
        }

        [$user, $isNew] = $this->findOrCreate((string) $googleUser->getId(), $email, (string) ($googleUser->getName() ?: Str::before($email, '@')), $googleUser->getAvatar());

        if (! $user->is_active) {
            return $this->frontendUrl(['error' => 'account_suspended']);
        }

        $code = Str::random(self::CODE_LENGTH);
        Cache::put($this->cacheKey($code), ['user_id' => $user->id, 'is_new' => $isNew], self::CODE_TTL_SECONDS);

        return $this->frontendUrl(['code' => $code]);
    }

    /** @return array{0: User, 1: string, 2: bool} reader, token, whether the account was just created */
    public function exchange(string $code): array
    {
        $payload = Cache::pull($this->cacheKey($code));
        $user = $payload ? $this->userRepository->findReaderById((int) $payload['user_id']) : null;
        if (! $user) {
            abort(422, getLogicLang('auth_google_code_invalid'));
        }
        $this->authService->ensureActive($user);

        return [$user->load('interests'), $this->authService->issueToken($user), (bool) $payload['is_new']];
    }

    /** @return array{0: User, 1: bool} */
    private function findOrCreate(string $googleId, string $email, string $name, ?string $avatarUrl): array
    {
        if ($user = $this->userRepository->findByGoogleId($googleId)) {
            return [$user, false];
        }

        // Google has verified this address, so an existing email account is linked, not duplicated
        if ($user = $this->userRepository->findReaderByEmail($email)) {
            $this->userRepository->adminUpdate($user, [
                'google_id' => $googleId,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);

            return [$user, false];
        }

        $user = DB::transaction(fn () => $this->userRepository->adminCreate([
            'name' => Str::limit($name, 80, ''),
            'email' => $email,
            'google_id' => $googleId,
            'email_verified_at' => now(),
            'lang' => (app()->getLocale() === 'en' ? LangEnum::ENGLISH : LangEnum::ARABIC)->value,
            'is_active' => true,
        ]));

        $this->copyAvatar($user, $avatarUrl);

        return [$user, true];
    }

    /** Keeps a local copy of the Google picture; a failed download just leaves the monogram. */
    private function copyAvatar(User $user, ?string $avatarUrl): void
    {
        if (! $avatarUrl) {
            return;
        }

        try {
            $user->addMediaFromUrl($avatarUrl)->usingFileName('avatar.jpg')->toMediaCollection('avatar');
        } catch (Throwable $e) {
            Log::info('Google avatar not copied', ['user_id' => $user->id, 'error' => $e->getMessage()]);
        }
    }

    private function frontendUrl(array $query): string
    {
        return rtrim(config('app.frontend_url'), '/').'/auth/google/callback?'.http_build_query($query);
    }

    private function cacheKey(string $code): string
    {
        return 'google-auth:'.hash('sha256', $code);
    }
}
