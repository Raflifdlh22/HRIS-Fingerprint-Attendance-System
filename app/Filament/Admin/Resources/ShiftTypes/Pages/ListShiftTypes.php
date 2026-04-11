<?php

namespace App\Filament\Admin\Resources\ShiftTypes\Pages;

use App\Filament\Admin\Resources\ShiftTypes\ShiftTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListShiftTypes extends ListRecords
{
    protected static string $resource = ShiftTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
