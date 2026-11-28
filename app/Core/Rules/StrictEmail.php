<?php

namespace App\Core\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrictEmail implements ValidationRule
{
    public function __construct(
        private ?string $message = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            return;
        }

        $passes = validator(
            ['email' => $value],
            ['email' => ['email:strict', 'regex:/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/']],
        )->passes();

        if (! $passes) {
            $fail($this->message ?? __('dashboard.admin.validation_invalid'));
        }
    }
}
