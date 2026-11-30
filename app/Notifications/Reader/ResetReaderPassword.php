<?php

namespace App\Notifications\Reader;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/** Password reset for readers: the link opens the web frontend's /reset-password page. */
class ResetReaderPassword extends ResetPassword
{
    protected function resetUrl($notifiable): string
    {
        return rtrim(config('app.frontend_url'), '/').'/reset-password?'.http_build_query([
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
    }

    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject(getLogicLang('mail_reset_subject'))
            ->greeting(getLogicLang('mail_greeting'))
            ->line(getLogicLang('mail_reset_line'))
            ->action(getLogicLang('mail_reset_action'), $url)
            ->line(getLogicLang('mail_reset_expiry', ['count' => config('auth.passwords.users.expire')]))
            ->line(getLogicLang('mail_ignore_line'))
            ->salutation(getLogicLang('mail_salutation'));
    }
}
