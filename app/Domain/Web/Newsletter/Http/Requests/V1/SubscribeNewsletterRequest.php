<?php

namespace App\Domain\Web\Newsletter\Http\Requests\V1;

use App\Core\Rules\StrictEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubscribeNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('email')) {
            $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
        }
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'max:255',
                new StrictEmail(getVdLang('newsletter_email_invalid')),
                Rule::unique('newsletter_subscribers', 'email'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => getVdLang('newsletter_email_required'),
            'email.unique' => getVdLang('newsletter_already_subscribed'),
        ];
    }
}
