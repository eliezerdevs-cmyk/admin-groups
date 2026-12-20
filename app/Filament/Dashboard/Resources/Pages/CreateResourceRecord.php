<?php

namespace App\Filament\Dashboard\Resources\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

abstract class CreateResourceRecord extends CreateRecord
{
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Registro creado')
            ->body('El registro se creó correctamente.');
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->color('success');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
