<?php
namespace App\Domain\Core\Auth\Http\Requests\V1;


use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'phone' => ['required','string', 'exists:users,phone'],
            'otp' => ['required','integer'],
            'fcm_token' => ['sometimes','nullable','string'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'phone.required' => getVdLang('phone_required'),
            'phone.string' => getVdLang('phone_string'),
            'phone.exists' => getVdLang('phone_not_found'),
            'otp.required' => getVdLang('otp_required'),
            'otp.string' => getVdLang('otp_string'),
        ];
    }
}
