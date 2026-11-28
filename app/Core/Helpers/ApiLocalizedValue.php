<?php

namespace App\Core\Helpers;

class ApiLocalizedValue
{
    /**
     * Resolve a translatable value to a single string for the current (or given) locale.
     *
     * Accepts:
     * - string / number
     * - Spatie-style map: ['ar' => '...', 'en' => '...']
     */
    public static function resolve(mixed $value, ?string $locale = null, string $fallbackLocale = 'ar'): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value) || is_numeric($value)) {
            return (string) $value;
        }

        if (! is_array($value)) {
            return null;
        }

        $locale ??= app()->getLocale();

        foreach ([$locale, $fallbackLocale] as $key) {
            $candidate = $value[$key] ?? null;
            if (is_string($candidate) && $candidate !== '') {
                return $candidate;
            }
        }

        foreach ($value as $candidate) {
            if (is_string($candidate) && $candidate !== '') {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Resolve a Spatie translatable model attribute for the current locale.
     */
    public static function fromModel(object $model, string $attribute, ?string $locale = null, string $fallbackLocale = 'ar'): ?string
    {
        $locale ??= app()->getLocale();

        if (method_exists($model, 'getTranslation')) {
            $value = $model->getTranslation($attribute, $locale, false);
            if (is_string($value) && $value !== '') {
                return $value;
            }

            $fallback = $model->getTranslation($attribute, $fallbackLocale, false);
            if (is_string($fallback) && $fallback !== '') {
                return $fallback;
            }
        }

        return self::resolve($model->{$attribute} ?? null, $locale, $fallbackLocale);
    }
}
