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
                    ->label('Nama Perangkat')
                    ->required(),
                TextInput::make('serial_number')
                    ->label('Nomor Seri')
                    ->required(),
                TextInput::make('ip_address')
                    ->label('Alamat IP')
                    ->required(),
                TextInput::make('port')
                    ->label('Port')
                    ->required()
                    ->numeric()
                    ->default(80),
                TextInput::make('model')
                    ->label('Model')
                    ->required()
                    ->default('X-1200'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                        'maintenance' => 'Perawatan',
                    ])->default('active')
                    ->required(),
                Textarea::make('api_endpoint')
                    ->label('Endpoint API')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('username')
                    ->label('Username')
                    ->default(null),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->default(null),
                Textarea::make('settings')
                    ->label('Pengaturan')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
