<?php

namespace App\Filament\Admin\Resources\Schedules\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;

use function Laravel\Prompts\select;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Jadwal Kerja')
                    ->description('Atur jadwal kerja pegawai')
                    ->schema([

                        Select::make('employee_id')
                            ->label('Pegawai')
                            ->relationship('employee', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('shift_type_id')
                            ->label('Shift')
                            ->relationship('shiftType', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('work_date')
                            ->label('Tanggal Kerja')
                            ->required()
                            ->minDate(now())
                            ->displayFormat('d M Y'),

                    ])->columns(2),
            ]);
    }
}
