<?php

namespace App\Filament\Admin\Resources\ShiftTypes\Pages;

use App\Filament\Admin\Resources\ShiftTypes\ShiftTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditShiftType extends EditRecord
{
    protected static string $resource = ShiftTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
