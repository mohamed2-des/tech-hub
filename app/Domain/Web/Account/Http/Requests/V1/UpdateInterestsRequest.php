<?php

namespace App\Domain\Web\Account\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInterestsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // An empty list is allowed: the reader follows nothing
            'interests' => ['present', 'array', 'max:30'],
            'interests.*' => ['integer', 'distinct', Rule::exists('article_categories', 'id')->where('is_active', true)],
        ];
    }

    public function messages(): array
    {
        return [
            'interests.*.exists' => getVdLang('account_interest_invalid'),
        ];
    }
}
