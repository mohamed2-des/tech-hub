<?php

namespace App\Models\User\Eloquent;

use App\Models\User\User;
use App\Models\User\UserRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentUserRepository extends EloquentBaseRepository implements UserRepository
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

    public function findReaderByEmail(string $email): ?User
    {
        return $this->model::where('email', mb_strtolower($email))->first();
    }

    public function findReaderById(int $id): ?User
    {
        return $this->model::find($id);
    }

    public function findByGoogleId(string $googleId): ?User
    {
        return $this->model::where('google_id', $googleId)->first();
    }

    public function syncInterests(User $user, array $categoryIds): void
    {
        $user->interests()->sync($categoryIds);
    }
}
