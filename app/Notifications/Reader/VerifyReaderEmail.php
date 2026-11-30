<?php

namespace App\Notifications\Reader;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

/**
 * Email verification for readers. The link opens the web frontend (/verify-email), which
 * calls the API with the same parameters; the signature is relative so it holds behind a proxy.
 */
class VerifyReaderEmail extends VerifyEmail
{
    private const EXPIRES_MINUTES = 60 * 24;

    protected function verificationUrl($notifiable): string
    {
        $apiPath = URL::temporarySignedRoute(
            'web.auth.verify',
            Carbon::now()->addMinutes(self::EXPIRES_MINUTES),
            ['id' => $notifiable->getKey(), 'hash' => sha1($notifiable->getEmailForVerification())],
            absolute: false,
        );

        parse_str((string) parse_url($apiPath, PHP_URL_QUERY), $query);

        return rtrim(config('app.frontend_url'), '/').'/verify-email?'.http_build_query([
            'id' => $notifiable->getKey(),
            'hash' => sha1($notifiable->getEmailForVerification()),
            'expires' => $query['expires'] ?? null,
            'signature' => $query['signature'] ?? null,
        ]);
    }

    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject(getLogicLang('mail_verify_subject'))
            ->greeting(getLogicLang('mail_greeting'))
            ->line(getLogicLang('mail_verify_line'))
            ->action(getLogicLang('mail_verify_action'), $url)
            ->line(getLogicLang('mail_verify_expiry'))
            ->line(getLogicLang('mail_ignore_line'))
            ->salutation(getLogicLang('mail_salutation'));
    }
}
