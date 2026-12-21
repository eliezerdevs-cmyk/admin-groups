<?php

namespace App\Filament\Dashboard\Resources\Attendances;

use App\Filament\Dashboard\Resources\Attendances\Pages\CreateAttendance;
use App\Filament\Dashboard\Resources\Attendances\Pages\EditAttendance;
use App\Filament\Dashboard\Resources\Attendances\Pages\ListAttendances;
use App\Filament\Dashboard\Resources\Attendances\RelationManagers\AttendanceMovementsRelationManager;
use App\Filament\Dashboard\Resources\Attendances\Schemas\AttendanceForm;
use App\Filament\Dashboard\Resources\Attendances\Tables\AttendancesTable;
use App\Models\Attendance;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Asistencias';

    protected static ?string $modelLabel = 'Asistencia';

    protected static ?string $pluralModelLabel = 'Asistencias';

    protected static ?string $slug = 'asistencias';

    protected static ?string $recordTitleAttribute = 'work_date';

    public static function form(Schema $schema): Schema
    {
        return AttendanceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AttendancesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            AttendanceMovementsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAttendances::route('/'),
            'create' => CreateAttendance::route('/create'),
            'edit' => EditAttendance::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'movements']);
    }
}
