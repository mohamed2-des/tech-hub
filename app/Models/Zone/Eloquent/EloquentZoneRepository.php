<?php
namespace App\Models\Zone\Eloquent;

use App\Models\Zone\ZoneRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentZoneRepository extends EloquentBaseRepository implements ZoneRepository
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

    public function getZoneWithClients($id)
    {
        return $this->model::with('clients')->findOrFail($id);
    }

    public function getZoneWithCouriers($id)
    {
        return $this->model::with('couriers')->find($id);
    }

    public function getZoneWithTechnicians($id)
    {
        return $this->model::with('technicians')->findOrFail($id);
    }




    public function getActiveZones()
    {
        return $this->model::where('is_active', 1)->get();
    }


    public function findZoneByPoint(float $lat, float $lng)
    {
        // Get cached active zones
        $zones = \Illuminate\Support\Facades\Cache::remember('zones:active', 3600, function () {
            return $this->getActiveZones();
        });
        // Filter by bounding box first (fast), then check polygon (precise)
        foreach ($zones as $zone) {
            if ($zone->containsPoint($lat, $lng)) {
                return $zone;
            }
        }

        return null;
    }
}
