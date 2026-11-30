<?php

namespace App\Models\User\Eloquent;


use Illuminate\Support\Facades\DB;
use App\Models\User\UserRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentUserRepository extends EloquentBaseRepository implements UserRepository
{
    // public function __construct(User $model, private ShiftTimeRepository $shiftTimeRepository)
    // {
    //     return parent::__construct($model);
    // }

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

    public function createRelatedDataOfTechnical($user, $data)
    {
        $user->technician()->create([
            'category_id' => $data->category_id,
            'experience' => $data->experience,
            'bio' => $data->bio,
        ]);
        if (isset($data->sub_categories) && is_array($data->sub_categories)) {
            $user->technician->subcategories()->attach($data->sub_categories);
        }
        return $user;
    }



}
