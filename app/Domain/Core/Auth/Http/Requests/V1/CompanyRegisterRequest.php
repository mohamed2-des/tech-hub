<?php

namespace App\Domain\Core\Auth\Http\Requests\V1;

use App\Core\Helpers\ImagesRule;
use Illuminate\Foundation\Http\FormRequest;

class CompanyRegisterRequest extends FormRequest
{
    public function rules(): array
    {
        $imageRule = ImagesRule::getLineValidationRule('profile');
        $licenseImageRule = ImagesRule::getLineValidationRule('license_image');
        $rules = [
           'name' => 'required|string|max:255',
           'email' => 'required|email|unique:users,email',
           'license_number' => 'required|string|max:255|unique:companies,license_number',
           'phone' => 'nullable|string|max:20|unique:users,phone',
           'profile' => $imageRule,
           'license_image' => $licenseImageRule,
        ];
        return $rules;
    }



    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        $messages = [
            'name.required' => getVdLang('name_field_is_required'),
            'email.required' => getVdLang('email_field_is_required'),
            'email.email' => getVdLang('email_field_must_be_valid_email'),
            'email.unique' => getVdLang('email_already_exists'),
            'license_number.required' => getVdLang('license_number_field_is_required'),
            'license_number.unique' => getVdLang('license_number_already_exists'),
            'phone.unique' => getVdLang('phone_already_exists'),
        ];
        return $messages;
    }
}
