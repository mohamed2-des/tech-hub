<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->determineLocale($request);
        App::setLocale($locale);
        
        return $next($request);
    }

    private function determineLocale(Request $request): string
    {
        // Priority 1: Check if user is authenticated and has a lang preference
        if ($request->user() && $request->user()->lang) {
            return $this->mapUserLangToLocale($request->user()->lang);
        }

        // Priority 2: Check Accept-Language header
        $acceptLanguage = $request->header('Accept-Language');
        if ($acceptLanguage) {
            $locale = $this->parseAcceptLanguage($acceptLanguage);
            if ($this->isValidLocale($locale)) {
                return $locale;
            }
        }

        // Priority 3: Fall back to app default locale
        return config('app.locale', 'en');
    }

    /**
     * Map user's lang column value to locale string
     * Assuming: 1 = ar, 2 = en (adjust based on your database schema)
     *
     * @param int $lang
     * @return string
     */
    private function mapUserLangToLocale(int $lang): string
    {
        return match ($lang) {
            1 => 'ar',
            2 => 'en',
            default => config('app.locale', 'en'),
        };
    }


    private function parseAcceptLanguage(string $acceptLanguage): string
    {
        $languages = explode(',', $acceptLanguage);
        $primaryLanguage = trim(explode(';', $languages[0])[0]);
        
        $locale = strtolower(explode('-', $primaryLanguage)[0]);
        
        return $locale;
    }


    private function isValidLocale(string $locale): bool
    {
        $supportedLocales = ['ar', 'en']; // Add more locales as needed
        return in_array($locale, $supportedLocales);
    }
}
