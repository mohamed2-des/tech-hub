<?php

namespace App\Domain\Core\Coupon\Services\V1;

use App\Models\Coupon\Coupon;
use App\Models\Order\OrderRepository;
use App\Models\Coupon\CouponRepository;
use App\Models\CouponUsage\CouponUsage;
use App\Models\Purchase\PurchaseRepository;
use App\Models\CouponUsage\CouponUsageRepository;

class CouponService
{
    public function __construct(
        protected CouponRepository $couponRepository,
        protected CouponUsageRepository $couponUsageRepository,
        protected OrderRepository $orderRepository,
        protected PurchaseRepository $purchaseRepository
    ) {}


    public function validateCoupon(string $code, int $userId): Coupon
    {
        $coupon = $this->couponRepository->findByCode($code);

        if (!$coupon) {
            throw new \Exception(__('logic.coupon.invalid_code'));
        }
        if (!$this->couponRepository->isAvailable($coupon)) {
            throw new \Exception(__('logic.coupon.unavailable'));
        }
        if (!$this->couponRepository->availableForUser($coupon, $userId)) {
            throw new \Exception(__('logic.coupon.user_limit_exceeded'));
        }

        return $coupon;
    }


    public function recordUsage(Coupon $coupon, int $userId, float $discountAmount): CouponUsage
    {
        $couponUsage = $this->couponUsageRepository->recordUsage($coupon->id, $userId, $discountAmount);
        $this->couponRepository->incrementUsageCount($coupon);

        return $couponUsage;
    }


    public function calculateDiscountAmount(Coupon $coupon, float $fareBeforeDiscount): float
    {
        return $this->couponRepository->calculateDiscountAmount($coupon, $fareBeforeDiscount);
    }
    public function amountAfterTax(float $totalAmount): float
    {
        $taxRate = setting('general', 'app_share') / 100;
        $taxAmount = $totalAmount * $taxRate;
        return $totalAmount + $taxAmount;
    }


    public function getResponseForOrderAfterApplyingCoupon(int $orderId, Coupon $coupon)
    {
        $order = $this->orderRepository->getPurchaseOrderById($orderId);
        $purchase = $order->purchase;

        // 1️ حساب الخصم
        $couponAmount = $this->calculateDiscountAmount($coupon, $purchase->amount);

        // 2️ المبلغ بعد الخصم
        $amountAfterDiscount = $purchase->amount - $couponAmount;

        // 3️ الضريبة على المبلغ بعد الخصم
        $amountWithTax = $this->amountAfterTax($amountAfterDiscount);
        $addonAmount = $amountWithTax - $amountAfterDiscount;
        $this->purchaseRepository->adminupdate($purchase, [
            'coupon_id' => $coupon->id,
            'coupon_code' => $coupon->code,
            'amount' => $purchase->amount,
            'coupon_amount' => $couponAmount,
            'addon_amount' => $addonAmount,
            'total_amount' => $amountWithTax, // صافي المبلغ بعد الخصم + الضريبة
        ]);
        $this->recordUsage($coupon, $order->user_id, $couponAmount);
    }



    public function removeCouponFromOrder(int $orderId)
    {
        $order = $this->orderRepository->getPurchaseOrderById($orderId);
        $purchase = $order->purchase;
        $coupon = $this->couponRepository->find($purchase->coupon_id);
        if (!$purchase->coupon_id) {
            throw new \Exception(__('logic.coupon.no_coupon_applied'));
        }


        // Optionally: Remove the coupon usage record and decrement usage count
        $couponUsage = $this->couponUsageRepository->findByUserAndOrder($order->user_id, $purchase->coupon_id, $orderId);
        $this->couponUsageRepository->delete($couponUsage);
        $this->couponRepository->decrementUsageCount($coupon);

        // Get the original amount (before discount)
        $originalAmount = $purchase->amount;

        // Recalculate tax on the original amount (without coupon)
        $amountWithTax = $this->amountAfterTax($originalAmount);
        $addonAmount = $amountWithTax - $originalAmount;

        // Update purchase to remove coupon
        $this->purchaseRepository->adminupdate($purchase, [
            'coupon_id' => null,
            'coupon_code' => null,
            'amount' => $originalAmount,
            'coupon_amount' => 0,
            'addon_amount' => $addonAmount,
            'total_amount' => $amountWithTax,
        ]);


    }
}
