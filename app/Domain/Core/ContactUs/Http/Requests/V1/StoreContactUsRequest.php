<?php
namespace App\Domain\Core\ContactUs\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactUsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'name.required' => getVdLang('name_required'),
            'name.string' => getVdLang('name_string'),
            'name.max' => getVdLang('name_max'),
            'email.email' => getVdLang('email_email'),
            'email.max' => getVdLang('email_max'),
            'phone.string' => getVdLang('phone_string'),
            'phone.max' => getVdLang('phone_max'),
            'subject.string' => getVdLang('subject_string'),
            'subject.max' => getVdLang('subject_max'),
            'message.required' => getVdLang('message_required'),
            'message.string' => getVdLang('message_string'),
            'message.max' => getVdLang('message_max'),
        ];
    }
}

