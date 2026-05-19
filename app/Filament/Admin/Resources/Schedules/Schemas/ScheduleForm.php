<?php

namespace App\Filament\Admin\Resources\Schedules\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;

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

                        Select::make('month')
                            ->label('Bulan')
                            ->options([
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember',
                            ])
                            ->required(),

                        Select::make('year')
                            ->label('Tahun')
                            ->options([
                                2026 => 2026,
                                2027 => 2027,
                            ])
                            ->required(),

                    ])->columns(2),
            ]);
    }
}
