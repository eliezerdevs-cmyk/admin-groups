<?php

namespace App\Filament\Dashboard\Resources\Skills\Pages;

use App\Filament\Dashboard\Resources\Pages\EditResourceRecord;
use App\Filament\Dashboard\Resources\Skills\SkillResource;

class EditSkill extends EditResourceRecord
{
    protected static string $resource = SkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->makeDeleteAction(),
        ];
    }
}
