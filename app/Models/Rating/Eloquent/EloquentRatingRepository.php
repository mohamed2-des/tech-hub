<?php

namespace App\Models\Rating\Eloquent;


use Illuminate\Support\Facades\DB;
use App\Models\Rating\RatingRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentRatingRepository extends EloquentBaseRepository implements RatingRepository
{
    public function adminIndex()
    {
        return $this->all('created_at', request('order_by', 'desc'))->get();
    }

    public function adminForAPI()
    {
        return $this->all('created_at', request('order_by', 'desc'))->get();
    }

    public function adminPaginate()
    {
        $items = $this->all('created_at', request('order_by', 'desc'))->filter()->get();
        return $this->paginate($items, 15);
    }

    public function adminShow($model)
    {
        return $this->find($model);
    }

    public function adminShowUserRatings($user)
    {
        return $this->model
            ->where('rated_user_id', $user->id)
            ->with('user')
            ->paginate(15);
    }

    public function getAverageRatingAndCountForUser($userId)
    {
        return $this->model
            ->where('rated_user_id', $userId)
            ->selectRaw('COALESCE(AVG(rating), 0) as average')
            ->selectRaw('COUNT(*) as total')
            ->first();
    }


    public function adminShowUserRatingsStats($user)
    {
        $stats = $this->model
            ->select('rating', DB::raw('COUNT(*) as count'))
            ->where('rated_user_id', $user->id)
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray();
        $allRatings = array_fill(1, 5, 0);
        $merged = array_replace($allRatings, $stats);
        return $merged;
    }

    public function adminCreate($data)
    {
        return $this->create($data);
    }

    public function adminUpdate($model, $data)
    {
        return $this->update($model, $data);
    }

    public function adminDelete($model)
    {
        return $this->delete($model);
    }
    public function adminDeleteMany($ids)
    {
        return $this->model->whereIn('id', $ids)->each(function ($model) {
            $model->delete();
        });
    }
}
