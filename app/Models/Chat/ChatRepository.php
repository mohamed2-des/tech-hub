<?php
namespace App\Models\Chat;

use App\Repositories\BaseRepository;

interface ChatRepository extends BaseRepository
{
    public function adminShow($id);
    public function adminAll();
    public function adminGetByReservation($reservation_id);
    public function adminLock($id);
    public function adminUnlock($id);
    public function adminCreate($data);
    public function adminDelete($model);


}
