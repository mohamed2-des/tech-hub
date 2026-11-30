<?php

namespace App\Domain\Web\Account\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class DeleteAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $hasPassword = $this->user()?->password !== null;

        return [
            'password' => [$hasPassword ? 'required' : 'nullable', 'string', 'max:255'],
            'confirm_email' => [$hasPassword ? 'nullable' : 'required', 'string', 'max:255'],
        ];
    }
}
