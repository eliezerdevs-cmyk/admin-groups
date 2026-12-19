<?php

namespace App\Filament\Dashboard\Resources\Revivals;

use App\Filament\Dashboard\Resources\Revivals\Pages\CreateRevival;
use App\Filament\Dashboard\Resources\Revivals\Pages\EditRevival;
use App\Filament\Dashboard\Resources\Revivals\Pages\ListRevivals;
use App\Filament\Dashboard\Resources\Revivals\Pages\ViewRevival;
use App\Filament\Dashboard\Resources\Revivals\Schemas\RevivalForm;
use App\Filament\Dashboard\Resources\Revivals\Schemas\RevivalInfolist;
use App\Filament\Dashboard\Resources\Revivals\Tables\RevivalsTable;
use App\Models\Revival;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RevivalResource extends Resource
{
    protected static ?string $model = Revival::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Avivamientos';

    protected static ?string $modelLabel = 'Avivamiento';

    protected static ?string $pluralModelLabel = 'Avivamientos';

    protected static ?string $slug = 'avivamientos';

    protected static ?string $recordTitleAttribute = 'nombre completo';

    public static function form(Schema $schema): Schema
    {
        return RevivalForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RevivalInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RevivalsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRevivals::route('/'),
            'create' => CreateRevival::route('/create'),
            'view' => ViewRevival::route('/{record}'),
            'edit' => EditRevival::route('/{record}/edit'),
        ];
    }
}
