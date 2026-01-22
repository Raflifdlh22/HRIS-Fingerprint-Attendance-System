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
                    ->relationship('employee', 'name')
                    ->required(),
                DatePicker::make('attendance_date')
                    ->required(),
                TimePicker::make('check_in'),
                TimePicker::make('check_out'),
                Select::make('status')
                    ->options(['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent', 'leave' => 'Leave'])
                    ->default('present')
                    ->required(),
                TextInput::make('work_hours')
                    ->numeric()
                    ->default(null),
                Textarea::make('notes')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('source')
                    ->required()
                    ->default('fingerprint'),
            ]);
    }
}
