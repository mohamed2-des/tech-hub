<?php

namespace App\Domain\Core\Wallet\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreWithdrawalRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'bank_name' => ['required', 'string', 'max:255'],
            'account_holder_name' => ['required', 'string', 'max:255'],
            'iban' => ['required', 'string', 'size:24', 'regex:/^SA[0-9A-Za-z]{22}$/'],
            'account_number' => ['required', 'string', 'min:10', 'max:18', 'regex:/^[0-9]+$/'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function attributes(): array
    {
        return [
            'bank_name' => __('dashboard.withdrawal_requests.bank_name'),
            'account_holder_name' => __('dashboard.withdrawal_requests.account_holder_name'),
            'iban' => __('dashboard.withdrawal_requests.iban'),
            'account_number' => __('dashboard.withdrawal_requests.account_number'),
        ];
    }
}
