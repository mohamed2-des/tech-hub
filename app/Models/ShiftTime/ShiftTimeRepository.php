<?php

namespace App\Models\ShiftTime;

use App\Repositories\BaseRepository;
use Carbon\Carbon;

interface ShiftTimeRepository extends BaseRepository
{
    public function adminIndex();
    public function adminForAPI();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminDeleteMany($ids);
    // ====================================
    public function getAvailableUsersByDayAndTime($date,Carbon $time);
    public function adminUpdateOrCreate($user, $data);
}
