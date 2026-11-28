<?php
namespace App\Models\Purchase\Eloquent;

use App\Models\Purchase\PurchaseRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentPurchaseRepository extends EloquentBaseRepository implements PurchaseRepository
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
}