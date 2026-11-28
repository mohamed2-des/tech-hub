<?php

namespace App\Domain\Core\Purchase\Services\V1;

use App\Enums\Purchase\PurchaseEnum;
use App\Enums\Shared\StatusEnum;
use App\Models\Coupon\Coupon;
use App\Models\Purchase\PurchaseRepository;
use App\Models\User\User;
use App\Settings\GeneralSettings;

class PurchaseService
{
    public function __construct(
        protected PurchaseRepository $purchaseRepository,
        protected GeneralSettings $settings
    ) {}

    /**
     * Create purchase record for reservation
     */
    public function createPurchaseForReservation(
        int $userId,
        int $reservationId,
        int $paymentMethod,
        ?float $reservationPrice,
        ?Coupon $coupon = null,
        ?string $reservationCode = null
    ) {
        $amounts = $this->calculatePurchaseAmounts($reservationPrice, $coupon);

        return $this->purchaseRepository->create([
            'user_id' => $userId,
            'coupon_id' => $coupon?->id,
            'purchase_date' => now(),
            'amount' => $amounts['amount'],
            'addon_amount' => $amounts['addon_amount'],
            'coupon_amount' => $amounts['coupon_amount'],
            'total_amount' => $amounts['total_amount'],
            'purchasable_type' => 2, // Reservation from AppServiceProvider morphMap
            'purchasable_id' => $reservationId,
            'code' => $reservationCode,
            'via' => $this->mapPaymentMethodToPurchaseVia($paymentMethod),
            'status' => 1, // Success
        ]);
    }

    /**
     * Calculate purchase amounts
     */
    public function calculatePurchaseAmounts(?float $basePrice = null, ?Coupon $coupon = null): array
    {
        // Use reservation price if provided, otherwise fall back to settings
        if ($basePrice === null) {
            $basePrice = floatval(setting('general', 'reservation_fee'));
        } else {
            $basePrice = floatval($basePrice);
        }

        // Calculate coupon discount
        $couponDiscount = 0;
        if ($coupon) {
            if ($coupon->type === Coupon::TYPE_PERCENTAGE) {
                $couponDiscount = ($basePrice * $coupon->amount) / 100;

                // Apply max discount limit if set
                if ($coupon->max_discount_amount) {
                    $couponDiscount = min($couponDiscount, $coupon->max_discount_amount);
                }
            } else {
                // Fixed amount
                $couponDiscount = min($coupon->amount, $basePrice);
            }
        }

        // Calculate totals
        $addonAmount = 0; // No addons for now
        $totalAmount = $basePrice - $couponDiscount + $addonAmount;

        return [
            'amount' => $basePrice,
            'coupon_amount' => $couponDiscount,
            'addon_amount' => $addonAmount,
            'total_amount' => max(0, $totalAmount), // Ensure non-negative
        ];
    }

    /**
     * Calculate app and technician shares
     */
    public function calculateShares(float $totalAmount): array
    {
        $appPercentage = floatval($this->settings->app_percentage ?? 0);
        $appShare = ($totalAmount * $appPercentage) / 100;
        $technicianShare = $totalAmount - $appShare;

        return [
            'app_share' => $appShare,
            'technician_share' => max(0, $technicianShare),
        ];
    }

    /**
     * Map PaymentMethodEnum to Purchase.via format
     */
    private function mapPaymentMethodToPurchaseVia(int $paymentMethod): int
    {
        return match ($paymentMethod) {
            1 => 1, // PAY_WHEN_ARRIVE -> Wallet (cash payment)
            2 => 1, // WALLET -> Wallet
            3 => 4, // APPLE_PAY -> apple pay
            4 => 2, // MASTER_CARD -> mada/card
            5 => 3, // VISA -> visa
            default => 1,
        };
    }

    public function refundPurchase(int $purchaseId, User $user): bool
    {
        $purchase = $this->purchaseRepository->find($purchaseId);
        if ($purchase->user_id !== $user->id) {
            throw new \Exception(getLogicLang('not_found'));
        }
        $user->wallet->deposit($purchase->total_amount * 100,[
            'type' => 'refund_purchase',
            'reservation_number' => $purchase->purchasable->code,
        ]);
        $purchase->update([
            'status' => PurchaseEnum::REFUNDED->value,
            'refund_date' => now(),
        ]);
        $purchase->refresh();
        return true ;
    }

    public function createPurchaseForOrder($order)
    {
        $subTotal = $order->orderItems()->sum('sub_total');
        $taxedTotal = $this->amountAfterTax($subTotal);
        $this->purchaseRepository->create([
            'user_id' => $order->user_id,
            'purchase_date' => now(),
            'amount' => $subTotal,
            'purchasable_type' => 1, // Order from AppServiceProvider morphMap
            'purchasable_id' => $order->id,
            'via' => 1,
            'status' => StatusEnum::WAIT_FOR_PAYMENT->value,
            'addon_amount' => $taxedTotal - $subTotal,
            'coupon_amount' => 0,
            'total_amount' => $taxedTotal,
        ]);
    }

    // make function to add 15% tax to purchase total amount
    public function amountAfterTax(float $totalAmount): float
    {
        $taxRate = setting('general', 'app_share') / 100;
        $taxAmount = $totalAmount * $taxRate;
        return $totalAmount + $taxAmount;
    }

    public function updatePurchase($purchase, array $data)
    {
        $this->purchaseRepository->update($purchase, $data);
    }
}
