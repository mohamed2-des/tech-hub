<?php
namespace App\Models\CouponUsage;

use App\Repositories\BaseRepository;

interface CouponUsageRepository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);
    public function recordUsage(int $couponId, int $userId, float $discountAmount, ?\DateTime $usedAt = null);
    public function getUserCouponUsages(int $userId);
    public function findByUserAndOrder(int $userId, int $couponId, int $orderId);
    
}
