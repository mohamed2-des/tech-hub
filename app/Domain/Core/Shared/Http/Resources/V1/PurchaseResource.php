<?php

namespace App\Domain\Core\Shared\Http\Resources\V1;

use Illuminate\Http\Request;
use App\Enums\Purchase\PaymentMethodEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'coupon_id' => $this->coupon_id,
            'coupon_code' => $this->coupon_code,
            'purchase_date' => $this->purchase_date,
            'via' => [
                'value' => $this->via,
                'label' => PaymentMethodEnum::fromValue($this->via)?->toString(),
                'image' => PaymentMethodEnum::fromValue($this->via)?->toImage(),
            ],
            'amount' => (float)$this->amount,
            'code' => $this->code,
            'status' => $this->status,
            'addon_amount' => (float)$this->addon_amount,
            'coupon_amount' => (float)$this->coupon_amount,
            'total_amount' => (float)$this->total_amount,
        ];
    }
}
