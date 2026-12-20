<?php

namespace App\Filament\Dashboard\Resources\Concerns;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;

class ResourceTableActions
{
    public static function create(): CreateAction
    {
        return CreateAction::make()
            ->color('success')
            ->successNotification(self::successNotification(
                'Registro creado',
                'El registro se creó correctamente.',
            ));
    }

    public static function view(): ViewAction
    {
        return ViewAction::make()->color('gray');
    }

    public static function edit(): EditAction
    {
        return EditAction::make()
            ->color('warning')
            ->successNotification(self::successNotification(
                'Cambios guardados',
                'Los cambios se guardaron correctamente.',
            ))
            ->successRedirectUrl(fn (Page $livewire): string => $livewire->getResource()::getUrl('index'));
    }

    public static function bulkActions(
        bool $includeForceDelete = true,
        bool $includeRestore = true,
    ): BulkActionGroup {
        $actions = [
            DeleteBulkAction::make()
                ->color('danger')
                ->successNotification(self::successNotification(
                    'Registros eliminados',
                    'Los registros seleccionados se eliminaron correctamente.',
                )),
        ];

        if ($includeForceDelete) {
            $actions[] = ForceDeleteBulkAction::make()
                ->color('danger')
                ->successNotification(self::successNotification(
                    'Registros eliminados permanentemente',
                    'Los registros seleccionados se eliminaron permanentemente.',
                ));
        }

        if ($includeRestore) {
            $actions[] = RestoreBulkAction::make()
                ->color('success')
                ->successNotification(self::successNotification(
                    'Registros restaurados',
                    'Los registros seleccionados se restauraron correctamente.',
                ));
        }

        return BulkActionGroup::make($actions);
    }

    private static function successNotification(string $title, string $body): Notification
    {
        return Notification::make()
            ->success()
            ->title($title)
            ->body($body);
    }
}
