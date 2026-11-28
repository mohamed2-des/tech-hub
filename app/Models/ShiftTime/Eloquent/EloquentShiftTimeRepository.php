<?php

namespace App\Models\ShiftTime\Eloquent;


use Carbon\Carbon;
use App\Enums\Shared\WeekEnum;
use App\Repositories\EloquentBaseRepository;
use App\Models\ShiftTime\ShiftTimeRepository;

class EloquentShiftTimeRepository extends EloquentBaseRepository implements ShiftTimeRepository
{

    public function adminIndex()
    {
        return $this->all('created_at', request('order_by', 'desc'))->get();
    }

    public function adminForAPI()
    {
        return $this->all('created_at', request('order_by', 'desc'))->get();
    }

    public function adminGetByDay($day)
    {
        return $this->model->where('day_week', $day)->with('shift')->get();
    }





    public function adminPaginate()
    {
        $items = $this->all()->filter()->get();
        return $this->paginate($items, 15);
    }

    public function adminShow($model)
    {
        return $this->find($model);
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
    // ====================================

    public function getByUserId($userId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->orderBy('day_week', 'asc')
            ->get();
    }


    public function getAvailableUsersByDayAndTime($date,$time)
    {
        $dayName = $date->format('l');
        $dayNum = WeekEnum::fromName($dayName)->value;
        return $this->model
            ->where('day_week', $dayNum)
            ->where('is_active', true)
            ->where('from', '<=', $time->format('H:i:s'))
            ->where('to', '>=', $time->format('H:i:s'))
            ->with('user')
            ->get()
            ->pluck('user');
    }





    public function adminUpdateOrCreate($user, $data)
    {
        $days = [
            'saturday' => WeekEnum::SATURDAY->value,
            'sunday' => WeekEnum::SUNDAY->value,
            'monday' => WeekEnum::MONDAY->value,
            'tuesday' => WeekEnum::TUESDAY->value,
            'wednesday' => WeekEnum::WEDNESDAY->value,
            'thursday' => WeekEnum::THURSDAY->value,
            'friday' => WeekEnum::FRIDAY->value,
        ];

        foreach ($days as $dayName => $dayValue) {
            $dayData = $data->$dayName;

            if ($dayData !== null) {
                $this->model->updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'day_week'  => $dayValue,
                        'from'      => $dayData->from,
                        'to'        => $dayData->to,
                        'is_active' => $dayData->is_active,
                    ],
                );
            }
        }
    }
}
