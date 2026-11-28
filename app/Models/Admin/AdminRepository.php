<?php

namespace App\Models\Admin;

use App\Repositories\BaseRepository;

interface AdminRepository extends BaseRepository
{
    public function adminIndex();

    public function adminShow($id);

    public function adminCreate($data);

    public function adminUpdate($model, $data);

    public function adminDelete($model);

    public function adminUpdateMany($ids, $data);

    public function adminDeleteMany($ids);

    // Authentication
    public function findByEmail($email);
}
