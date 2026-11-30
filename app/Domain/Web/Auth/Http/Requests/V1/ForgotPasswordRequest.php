<?php

namespace App\Domain\Web\Auth\Http\Requests\V1;

use App\Core\Rules\StrictEmail;
use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'max:255', new StrictEmail(getVdLang('auth_email_invalid'))],
        ];
    }
}
