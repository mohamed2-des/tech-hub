<?php
namespace App\Models\Zone;

use App\Repositories\BaseRepository;

interface ZoneRepository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);
    public function getZoneWithClients($id);
    public function getZoneWithCouriers($id);
    public function getZoneWithTechnicians($id);
    public function getActiveZones();
    public function findZoneByPoint(float $lat, float $lng);
}
