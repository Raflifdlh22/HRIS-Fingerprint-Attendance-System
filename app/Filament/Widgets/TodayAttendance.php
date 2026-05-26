<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;

class TodayAttendance extends TableWidget
{
    protected static ?string $heading =
    'Pegawai Hadir Hari Ini';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(

                Attendance::query()

                    ->whereDate('attendance_date', today())

                    ->whereNotNull('check_in')

                    ->latest()

            )
            ->columns([

                TextColumn::make('employee.name')
                    ->label('Nama Pegawai')
                    ->searchable(),

                TextColumn::make('check_in')
                    ->label('Jam Masuk')
                    ->badge()
                    ->color('success'),

                TextColumn::make('check_out')
                    ->label('Jam Pulang')
                    ->badge()
                    ->color('danger'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {

                        'present' => 'success',
                        'late' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
