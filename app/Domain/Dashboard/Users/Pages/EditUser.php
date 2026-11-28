<?php

namespace App\Domain\Dashboard\Users\Pages;

use App\Domain\Dashboard\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;
class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }



    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Fill the role_id from the user's current role
        $data['role_id'] = $this->record->roles->first()?->id;
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {

        if (isset($data['role_id'])) {
            $record->syncRoles(Role::find($data['role_id']));
        }
        unset($data['role_id']);

        // Update the record first
        $record->update($data);
        
        // Sync the role
     
        
        return $record;
    }



}
