<?php
namespace App\Models\Coupon\Eloquent;

use App\Models\Coupon\CouponRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentCouponRepository extends EloquentBaseRepository implements CouponRepository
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

    public function isExpired($model): bool
    {
        if (!$this->model->end_date) {
            return false;
        }
        return now()->isAfter($this->model->end_date);
    }

    public function isNotStarted($model): bool
    {
        if (!$this->model->start_date) {
            return false;
        }
        return now()->isBefore($this->model->start_date);
    }

    public function isAvailable($model): bool
    {
        return $model->is_active &&
               !$this->isExpired($model) &&
               !$this->isNotStarted($model) &&
               ($model->total_usage_limit === null || $model->used_count < $model->total_usage_limit);
    }
    public function availableForUser($model, $userId): bool
    {
        return $model->usage_limit_per_user === null || $model->usages()->where('user_id', $userId)->count() < $model->usage_limit_per_user;
    }
    public function calculateDiscountAmount($model, float $fareBeforeDiscount): float
    {
        if ($model->type == $model::TYPE_FIXED_AMOUNT) {
            // Fixed amount: discount cannot exceed the fare
            return min($model->amount, $fareBeforeDiscount);
        } else {
            // Percentage discount
            $percentageDiscount = ($fareBeforeDiscount * $model->amount) / 100;

            // Apply max_discount_amount limit if set
            if ($model->max_discount_amount) {
                $percentageDiscount = min($percentageDiscount, $model->max_discount_amount);
            }

            // Discount cannot exceed the fare
            return min($percentageDiscount, $fareBeforeDiscount);
        }
    }

    public function findByCode(string $code)
    {
        return $this->model::where('code', $code)->first();
    }

    public function incrementUsageCount($model): void
    {
        $model->increment('used_count');
    }

    public function decrementUsageCount($model): void
    {
        if ($model->used_count > 0) {
            $model->decrement('used_count');
        }
    }
}
