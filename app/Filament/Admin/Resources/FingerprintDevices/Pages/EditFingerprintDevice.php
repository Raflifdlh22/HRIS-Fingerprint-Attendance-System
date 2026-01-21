<?php

namespace App\Filament\Admin\Resources\FingerprintDevices\Pages;

use App\Filament\Admin\Resources\FingerprintDevices\FingerprintDeviceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFingerprintDevice extends EditRecord
{
    protected static string $resource = FingerprintDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
