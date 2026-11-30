<?php
namespace App\Models\ArticleCategory;

use App\Repositories\BaseRepository;

interface ArticleCategoryRepository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);

    public function webActive();
}
