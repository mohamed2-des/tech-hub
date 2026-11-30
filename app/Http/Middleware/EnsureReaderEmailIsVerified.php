<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Readers can sign in before confirming their email, but interactions (likes, comments,
 * bookmarks) need a confirmed address. Answers 403 in the API envelope with a localized message.
 */
class EnsureReaderEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            abort(403, getLogicLang('auth_email_not_verified'));
        }

        return $next($request);
    }
}
