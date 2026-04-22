<?php

namespace App\Filament\Admin\Resources\ShiftTypes\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;

class ShiftTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Shift')
                    ->required(),

                Forms\Components\TimePicker::make('start_time')
                    ->label('Jam Masuk')
                    ->required(),

                Forms\Components\TimePicker::make('end_time')
                    ->label('Jam Pulang')
                    ->required(),

                Forms\Components\TextInput::make('late_tolerance')
                    ->label('Toleransi Telat (Menit)')
                    ->numeric()
                    ->default(10),

                Forms\Components\TextInput::make('break_hours')
                    ->label('Istirahat')
                    ->numeric()
                    ->default(1),

                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
