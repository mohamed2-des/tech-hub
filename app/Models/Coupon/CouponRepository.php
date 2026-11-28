<?php
namespace App\Models\Coupon;

use App\Repositories\BaseRepository;

interface CouponRepository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);
    public function isExpired($model): bool;
    public function isNotStarted($model): bool;
    public function isAvailable($model): bool;
    public function availableForUser($model, $userId): bool;
    public function calculateDiscountAmount($model, float $fareBeforeDiscount): float;
    public function findByCode(string $code);
    public function incrementUsageCount($model): void;
    public function decrementUsageCount($model): void;
}
