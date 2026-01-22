<?php

namespace App\Filament\Admin\Resources\FingerprintDevices\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FingerprintDeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('device_name')
                    ->required(),
                TextInput::make('serial_number')
                    ->required(),
                TextInput::make('ip_address')
                    ->required(),
                TextInput::make('port')
                    ->required()
                    ->numeric()
                    ->default(80),
                TextInput::make('model')
                    ->required()
                    ->default('X-1200'),
                Select::make('status')
                    ->options(['active' => 'Active', 'inactive' => 'Inactive', 'maintenance' => 'Maintenance'])
                    ->default('active')
                    ->required(),
                Textarea::make('api_endpoint')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('username')
                    ->default(null),
                TextInput::make('password')
                    ->password()
                    ->default(null),
                Textarea::make('settings')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
