<?php

namespace App\Domain\Dashboard\Users\Pages;

use App\Domain\Dashboard\Users\UserResource;
    use Filament\Resources\Pages\CreateRecord;
    use App\Enums\User\RoleEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;


    public function mutateFormDataBeforeCreate(array $data): array{
        // assign type 
        $data['type'] = RoleEnum::ADMIN->value;
        return $data;
    }


    public function handleRecordCreation(array $data): Model{

        DB::beginTransaction();
        try {
            $role = Role::find($data['role_id']);
            unset($data['role_id']);
            $user = parent::handleRecordCreation($data);
            $user->assignRole($role);
            DB::commit();
            return $user;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
