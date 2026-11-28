<?php
namespace App\Models\Rating;

use App\Repositories\BaseRepository;

interface RatingRepository extends BaseRepository
{
    public function adminIndex();
    public function adminForAPI();
    public function adminPaginate();
    public function adminShow($id);
    public function adminShowUserRatings($user);
    public function getAverageRatingAndCountForUser($userId);
    public function adminShowUserRatingsStats($user);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminDeleteMany($ids);

}
