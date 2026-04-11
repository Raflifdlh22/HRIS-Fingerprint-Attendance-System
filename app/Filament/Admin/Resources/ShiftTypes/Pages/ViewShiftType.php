<?php

namespace App\Filament\Admin\Resources\ShiftTypes\Pages;

use App\Filament\Admin\Resources\ShiftTypes\ShiftTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewShiftType extends ViewRecord
{
    protected static string $resource = ShiftTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
