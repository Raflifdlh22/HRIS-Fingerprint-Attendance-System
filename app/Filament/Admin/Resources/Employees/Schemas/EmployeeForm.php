<?php

namespace App\Filament\Admin\Resources\Employees\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('employee_id')
                    ->label('ID Pegawai')
                    ->required(),
                TextInput::make('name')
                    ->label('Nama Pegawai')
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('department')
                    ->label('Departemen')
                    ->required(),
                TextInput::make('position')
                    ->label('Jabatan')
                    ->required(),
                TextInput::make('fingerprint_id')
                    ->default(null),
                DatePicker::make('join_date')
                    ->label('Tanggal Bergabung')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
