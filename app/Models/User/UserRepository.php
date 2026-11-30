<?php

namespace App\Models\User;

use App\Repositories\BaseRepository;

interface UserRepository extends BaseRepository
{
    public function adminIndex();

    public function adminShow($id);

    public function adminCreate($data);

    public function adminUpdate($model, $data);

    public function adminDelete($model);

    public function adminUpdateMany($ids, $data);

    public function adminDeleteMany($ids);

    public function findReaderByEmail(string $email): ?User;

    public function findReaderById(int $id): ?User;

    public function findByGoogleId(string $googleId): ?User;

    /** Replaces the reader's followed categories. */
    public function syncInterests(User $user, array $categoryIds): void;
}
