<?php

namespace App\Domain\Web\Auth\Http\Requests\V1;

use App\Core\Rules\StrictEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'string', 'max:255', new StrictEmail(getVdLang('auth_email_invalid')), Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
            'interests' => ['sometimes', 'array', 'max:30'],
            'interests.*' => ['integer', Rule::exists('article_categories', 'id')->where('is_active', true)],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => getVdLang('auth_email_taken'),
            'password.confirmed' => getVdLang('auth_password_mismatch'),
            'password.min' => getVdLang('auth_password_rules'),
            'password.letters' => getVdLang('auth_password_rules'),
            'password.numbers' => getVdLang('auth_password_rules'),
            'interests.*.exists' => getVdLang('account_interest_invalid'),
        ];
    }
}
