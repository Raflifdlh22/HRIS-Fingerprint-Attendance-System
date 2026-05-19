<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Schedule;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;

class TodaySchedule extends TableWidget
{
    protected static ?string $heading = 'Jadwal Pegawai Hari Ini';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn(): Builder => Schedule::with(['employee', 'shiftType'])
                    ->whereDate('work_date', today())
            )
            ->columns([
                TextColumn::make('employee.name')
                    ->label('Pegawai')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('shiftType.name')
                    ->label('Shift')
                    ->sortable()
                    ->color(fn($state) => match ($state) {
                        'Pagi' => 'success',
                        'Malam' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('shiftType.start_time')
                    ->label('Jam Masuk'),

                TextColumn::make('shiftType.end_time')
                    ->label('Jam Pulang'),
            ])

            ->defaultSort('work_date')

            ->paginated(false); // biar langsung tampil semua
    }
}