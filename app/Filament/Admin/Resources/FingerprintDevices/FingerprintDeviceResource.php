<?php

namespace App\Filament\Admin\Resources\FingerprintDevices;

use App\Filament\Admin\Resources\FingerprintDevices\Pages\CreateFingerprintDevice;
use App\Filament\Admin\Resources\FingerprintDevices\Pages\EditFingerprintDevice;
use App\Filament\Admin\Resources\FingerprintDevices\Pages\ListFingerprintDevices;
use App\Filament\Admin\Resources\FingerprintDevices\Schemas\FingerprintDeviceForm;
use App\Filament\Admin\Resources\FingerprintDevices\Tables\FingerprintDevicesTable;
use App\Models\FingerprintDevice;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FingerprintDeviceResource extends Resource
{
    protected static ?string $model = FingerprintDevice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    Protected static ?string $navigationLabel = 'Data Perangkat Fingerprint';

    Protected static ?string $modelLabel = 'Data Perangkat Fingerprint';

    Protected static ?string $pluralModelLabel = 'Data Perangkat Fingerprint';

    protected static ?string $recordTitleAttribute = 'device_name';

    public static function form(Schema $schema): Schema
    {
        return FingerprintDeviceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FingerprintDevicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFingerprintDevices::route('/'),
            'create' => CreateFingerprintDevice::route('/create'),
            'edit' => EditFingerprintDevice::route('/{record}/edit'),
        ];
    }
}
