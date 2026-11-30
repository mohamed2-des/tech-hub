<?php

namespace App\Domain\Web\Account\Http\Requests\V1;

use App\Enums\Shared\LangEnum;
use App\Models\User\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name')) {
            $this->merge(['name' => trim((string) $this->input('name'))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:80'],
            'lang' => ['sometimes', 'required', 'integer', Rule::in(array_map(fn (LangEnum $lang) => $lang->value, LangEnum::cases()))],
            'avatar' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.User::AVATAR_MAX_KB],
            'remove_avatar' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'avatar.image' => getVdLang('account_avatar_invalid'),
            'avatar.mimes' => getVdLang('account_avatar_invalid'),
            'avatar.max' => getVdLang('account_avatar_invalid'),
        ];
    }
}
