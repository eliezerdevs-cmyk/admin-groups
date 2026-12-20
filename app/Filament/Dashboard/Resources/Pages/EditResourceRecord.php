<?php

namespace App\Filament\Dashboard\Resources\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

abstract class EditResourceRecord extends EditRecord
{
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Cambios guardados')
            ->body('Los cambios se guardaron correctamente.');
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()->color('info');
    }

    protected function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function makeDeleteAction(): DeleteAction
    {
        return DeleteAction::make()
            ->color('danger')
            ->successNotification($this->makeSuccessNotification(
                'Registro eliminado',
                'El registro se eliminó correctamente.',
            ))
            ->successRedirectUrl($this->getResource()::getUrl('index'));
    }

    protected function makeForceDeleteAction(): ForceDeleteAction
    {
        return ForceDeleteAction::make()
            ->color('danger')
            ->successNotification($this->makeSuccessNotification(
                'Registro eliminado permanentemente',
                'El registro se eliminó permanentemente.',
            ))
            ->successRedirectUrl($this->getResource()::getUrl('index'));
    }

    protected function makeRestoreAction(): RestoreAction
    {
        return RestoreAction::make()
            ->color('success')
            ->successNotification($this->makeSuccessNotification(
                'Registro restaurado',
                'El registro se restauró correctamente.',
            ))
            ->successRedirectUrl($this->getResource()::getUrl('index'));
    }

    protected function makeSuccessNotification(string $title, string $body): Notification
    {
        return Notification::make()
            ->success()
            ->title($title)
            ->body($body);
    }
}
