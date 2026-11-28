<?php
namespace App\Models\CouponUsage\Eloquent;

use App\Models\CouponUsage\CouponUsageRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentCouponUsageRepository extends EloquentBaseRepository implements CouponUsageRepository
{
    public function adminCreate($data)
    {
        return $this->model::create($data);
    }

    public function adminUpdate($model, $data)
    {
        $model->fill($data);
        $model->save();
        return $model;
    }

    public function adminDelete($model)
    {
        return $model->delete();
    }

    public function adminIndex()
    {
        return $this->all('created_at', request('order_by', 'desc'));
    }

    public function adminShow($id)
    {
        return $this->model::findOrFail($id);
    }

    public function adminUpdateMany($ids, $data)
    {
        return $this->model::whereIn('id', $ids)->update($data);
    }

    public function adminDeleteMany($ids)
    {
        return $this->model::whereIn('id', $ids)->delete();
    }

    public function recordUsage(int $couponId, int $userId, float $discountAmount, ?\DateTime $usedAt = null)
    {
        return $this->model::create([
            'coupon_id' => $couponId,
            'user_id' => $userId,
            'discount_amount' => $discountAmount,
            'used_at' => $usedAt ?? now(),
        ]);
    }
    public function getUserCouponUsages(int $userId)
    {
        return $this->model::where('user_id', $userId)->get();
    }


    public function findByUserAndOrder(int $userId, int $couponId, int $orderId)
    {
        return $this->model::where('user_id', $userId)
            ->where('coupon_id', $couponId)
            ->first();
    }





}
