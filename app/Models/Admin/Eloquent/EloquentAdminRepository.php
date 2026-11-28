<?php

namespace App\Models\Admin\Eloquent;

use App\Models\Admin\Admin;
use App\Models\Admin\AdminRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentAdminRepository extends EloquentBaseRepository implements AdminRepository
{
    public function __construct(Admin $model)
    {
        parent::__construct($model);
    }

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
        return $this->all('created_at', request('order_by', 'desc'))->with('media');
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

    /**
     * Find admin by email
     */
    public function findByEmail($email)
    {
        return $this->model::where('email', $email);
    }
}
