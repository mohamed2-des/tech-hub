<?php
namespace App\Domain\Core\Coupon\Http\Requests\V1;


use Illuminate\Foundation\Http\FormRequest;

class ApplyCouponRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'code' => 'required|string',
            'order_id' => 'required|integer|exists:orders,id'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        // by getVdLang
        return [
            'code.required' => getVdLang('coupon_code_required'),
            'order_id.required' => getVdLang('order_id_required'),
            'order_id.integer' => getVdLang('order_id_must_be_integer'),
            'order_id.exists' => getVdLang('order_not_found'),
        ];
    }

}
