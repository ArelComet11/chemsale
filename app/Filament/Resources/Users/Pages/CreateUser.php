<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\Customer;
use Filament\Resources\Pages\CreateRecord;
use Spatie\Permission\Models\Role;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        $user = $this->record;

        Role::firstOrCreate(['name' => $user->role, 'guard_name' => 'web']);
        $user->syncRoles([$user->role]);

        $rawState = $this->form->getRawState();
        if (! empty($rawState['direct_permissions'])) {
            $user->syncPermissions($rawState['direct_permissions']);
        }

        if ($user->role === 'customer') {
            Customer::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $user->name,
                    'email' => $user->email,
                    'telepon' => $user->phone,
                    'alamat' => $user->address,
                ]
            );
        }
    }
}
