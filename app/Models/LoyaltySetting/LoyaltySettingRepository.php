<?php
namespace App\Models\LoyaltySetting;

use App\Repositories\BaseRepository;

interface LoyaltySettingRepository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);
}