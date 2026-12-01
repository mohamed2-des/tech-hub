<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A suspended reader cannot interact (like, save, comment, report), even with a token
 * issued before the suspension. Suspending also revokes tokens; this covers the gap.
 */
class EnsureReaderIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && ! $request->user()->is_active) {
            abort(403, getLogicLang('auth_account_suspended'));
        }

        return $next($request);
    }
}
