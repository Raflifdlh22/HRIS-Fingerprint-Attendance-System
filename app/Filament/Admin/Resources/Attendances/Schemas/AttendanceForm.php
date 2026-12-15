<?php

namespace App\Filament\Admin\Resources\Attendances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('employee_id')
                    ->label('Pegawai')
                    ->relationship('employee', 'name')
                    ->required(),
                DatePicker::make('attendance_date')
                    ->label('Tanggal Absensi')
                    ->required(),
                TimePicker::make('check_in')
                    ->label('Masuk'),
                TimePicker::make('check_out')
                    ->label('Keluar'),
                Select::make('status')
                    ->label('Status')
                    ->options(['present' => 'Hadir', 'late' => 'Terlambat', 'absent' => 'Tidak Hadir', 'leave' => 'Cuti'])
                    ->default('present')
                    ->required(),
                TextInput::make('work_hours')
                    ->label('Jam Kerja')
                    ->numeric()
                    ->default(null),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('source')
                    ->required()
                    ->default('fingerprint'),
            ]);
    }
}
