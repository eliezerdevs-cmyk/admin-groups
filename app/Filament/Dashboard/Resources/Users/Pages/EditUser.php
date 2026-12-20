<?php

namespace App\Filament\Dashboard\Resources\Users\Pages;

use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;
use App\Filament\Dashboard\Resources\Users\UserResource;
use Filament\Actions\ViewAction;

class EditUser extends EditResourceRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->color('gray'),
            $this->makeDeleteAction(),
            $this->makeForceDeleteAction(),
            $this->makeRestoreAction(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['activityUsers'])) {
            $guardDay = null;
            foreach ($data['activityUsers'] as $item) {
                if (! empty($item['guard_day'])) {
                    $guardDay = $item['guard_day'];
                    break;
                }
            }
            $data['guard_day'] = $guardDay ?? ($data['guard_day'] ?? null);
        }

        return $data;
    }
}
