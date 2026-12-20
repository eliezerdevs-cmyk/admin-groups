<?php

namespace App\Filament\Dashboard\Resources\Groups\Pages;

use App\Filament\Dashboard\Resources\Groups\GroupResource;
use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;
use App\Models\User;
use Filament\Actions\ViewAction;

class EditGroup extends EditResourceRecord
{
    protected static string $resource = GroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->color('gray'),
            $this->makeDeleteAction(),
            $this->makeForceDeleteAction(),
            $this->makeRestoreAction(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (! empty($data['admin_user_id'])) {
            $data['admin_role_filter'] = User::find($data['admin_user_id'])
                ?->roles->first()
                ?->name;
        }

        if (! empty($data['aux_user_id'])) {
            $data['aux_role_filter'] = User::find($data['aux_user_id'])
                ?->roles->first()
                ?->name;
        }

        return $data;
    }
}
