<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Resources\Customers\CustomerResource;
use Filament\Resources\Pages\EditRecord;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function afterSave(): void
    {
        $user = $this->record->user;
        $rawState = $this->form->getRawState();

        if ($user && array_key_exists('user_is_active', $rawState)) {
            $user->update(['is_active' => (bool) $rawState['user_is_active']]);
        }
    }
}
