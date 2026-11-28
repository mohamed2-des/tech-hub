<?php

namespace App\Domain\Core\Coupon\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Domain\Core\Coupon\Services\V1\CouponService;
use App\Domain\Core\Coupon\Http\Requests\V1\ApplyCouponRequest;

class CouponController extends Controller
{
    public function __construct(private CouponService $couponService) {}


    public function applyCoupon(ApplyCouponRequest $request)
    {
        $data = $request->validated();
        $coupon = $this->couponService->validateCoupon($data['code'], auth()->id());
        $response = $this->couponService->getResponseForOrderAfterApplyingCoupon($data['order_id'], $coupon);
        return responseSuccess(message: getLogicLang('coupon_applied_success'));
    }

    public function removeCoupon(ApplyCouponRequest $request)
    {
        $data = $request->validated();
        $order = $this->couponService->removeCouponFromOrder($data['order_id']);
        return responseSuccess(message: getLogicLang('coupon_removed_success'));
    }
}
