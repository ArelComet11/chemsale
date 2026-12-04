<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Spatie\Permission\Models\Role;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $user = $this->record;

        Role::firstOrCreate(['name' => $user->role, 'guard_name' => 'web']);
        $user->syncRoles([$user->role]);

        $rawState = $this->form->getRawState();
        $user->syncPermissions($rawState['direct_permissions'] ?? []);
    }
}
