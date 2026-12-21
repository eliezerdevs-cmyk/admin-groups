<?php

namespace App\Filament\Dashboard\Resources\Attendances\RelationManagers;

use App\Filament\Dashboard\Resources\Attendances\AttendanceResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class AttendanceMovementsRelationManager extends RelationManager
{
    protected static string $relationship = 'movements';

    protected static ?string $title = 'Movimientos';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()?->can('view', $ownerRecord) ?? false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Movimiento')
                    ->options([
                        'entry' => 'Entrada',
                        'exit' => 'Salida',
                    ])
                    ->required(),
                DateTimePicker::make('occurred_at')
                    ->label('Fecha y hora')
                    ->seconds()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('type')
            ->columns([
                TextColumn::make('type')
                    ->label('Movimiento')
                    ->formatStateUsing(fn (string $state): string => $state === 'entry' ? 'Entrada' : 'Salida')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'entry' ? 'success' : 'warning'),
                TextColumn::make('occurred_at')
                    ->label('Fecha y hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
                TextColumn::make('source')
                    ->label('Origen')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'qr' => 'Código QR',
                        'automatic' => 'Cierre automático',
                        default => 'Formulario',
                    }),
                TextColumn::make('recordedBy.name')
                    ->label('Registrado por')
                    ->placeholder('Sistema'),
            ])
            ->recordActions([
                EditAction::make()
                    ->color('warning')
                    ->successNotification(Notification::make()
                        ->success()
                        ->title('Movimiento actualizado')
                        ->body('El movimiento se actualizó correctamente.'))
                    ->successRedirectUrl(AttendanceResource::getUrl('index')),
                DeleteAction::make()
                    ->color('danger')
                    ->successNotification(Notification::make()
                        ->success()
                        ->title('Movimiento eliminado')
                        ->body('El movimiento se eliminó correctamente.'))
                    ->successRedirectUrl(AttendanceResource::getUrl('index')),
            ]);
    }
}
