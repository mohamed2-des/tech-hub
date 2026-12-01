<?php

namespace App\Domain\Web\Auth\Services\V1;

use App\Domain\Web\Auth\DTOs\LoginDTO;
use App\Domain\Web\Auth\DTOs\RegisterDTO;
use App\Domain\Web\Auth\DTOs\ResetPasswordDTO;
use App\Enums\Shared\LangEnum;
use App\Models\User\User;
use App\Models\User\UserRepository;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Throwable;

class AuthService
{
    private const TOKEN_NAME = 'web';

    public function __construct(private UserRepository $userRepository) {}

    /** @return array{0: User, 1: string} the new reader and their token */
    public function register(RegisterDTO $data): array
    {
        $user = DB::transaction(function () use ($data) {
            $user = $this->userRepository->adminCreate([
                'name' => $data->name,
                'email' => $data->email,
                'password' => $data->password,
                // The language the reader signed up in becomes their mail and site language
                'lang' => $this->currentLang()->value,
                'is_active' => true,
            ]);
            $this->userRepository->syncInterests($user, $data->interests);

            return $user;
        });

        // Sends the verification mail (User::sendEmailVerificationNotification). A mail outage must not
        // fail the sign-up: the account exists and the reader can resend the link from the banner.
        try {
            event(new Registered($user));
        } catch (Throwable $e) {
            Log::warning('Verification mail not sent at sign-up', ['user_id' => $user->id, 'error' => $e->getMessage()]);
        }

        return [$user->load('interests'), $this->issueToken($user)];
    }

    /** @return array{0: User, 1: string} */
    public function login(LoginDTO $data): array
    {
        $user = $this->userRepository->findReaderByEmail($data->email);

        // Same message for an unknown email, a wrong password and a Google-only account
        if (! $user || $user->password === null || ! Hash::check($data->password, $user->password)) {
            abort(422, getLogicLang('auth_invalid_credentials'));
        }
        $this->ensureActive($user);

        return [$user->load('interests'), $this->issueToken($user)];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    public function me(User $user): User
    {
        return $user->load('interests');
    }

    /** Verifies the email from a signed link; already-verified readers simply succeed. */
    public function verifyEmail(int $id, string $hash): bool
    {
        $user = $this->userRepository->findReaderById($id);
        if (! $user || ! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(422, getLogicLang('auth_verification_link_invalid'));
        }

        if ($user->hasVerifiedEmail()) {
            return false;
        }

        $user->markEmailAsVerified();
        event(new Verified($user));

        return true;
    }

    public function resendVerification(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            abort(422, getLogicLang('auth_email_already_verified'));
        }

        $this->sendMail(fn () => $user->sendEmailVerificationNotification(), ['user_id' => $user->id]);
    }

    /** Never reveals whether the email exists: the controller always answers the same. */
    public function sendResetLink(string $email): void
    {
        $this->sendMail(fn () => Password::broker()->sendResetLink(['email' => $email]), ['purpose' => 'password_reset']);
    }

    public function resetPassword(ResetPasswordDTO $data): void
    {
        $status = Password::broker()->reset(
            ['email' => $data->email, 'password' => $data->password, 'token' => $data->token],
            function (User $user, string $password) {
                $this->userRepository->adminUpdate($user, ['password' => $password]);
                // A reset signs the reader out everywhere
                $user->tokens()->delete();
                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            abort(422, getLogicLang('auth_reset_link_invalid'));
        }
    }

    public function issueToken(User $user): string
    {
        return $user->createToken(self::TOKEN_NAME)->plainTextToken;
    }

    public function ensureActive(User $user): void
    {
        if (! $user->is_active) {
            abort(422, getLogicLang('auth_account_suspended'));
        }
    }

    /**
     * Runs a mail send; if the mail server fails, the technical reason is logged and the
     * reader gets a plain "try again shortly" (SMTP errors are not shown to readers).
     */
    private function sendMail(callable $send, array $context): void
    {
        try {
            $send();
        } catch (Throwable $e) {
            Log::warning('Reader mail not sent', [...$context, 'error' => $e->getMessage()]);
            abort(503, getLogicLang('mail_send_failed'));
        }
    }

    private function currentLang(): LangEnum
    {
        return app()->getLocale() === 'en' ? LangEnum::ENGLISH : LangEnum::ARABIC;
    }
}
