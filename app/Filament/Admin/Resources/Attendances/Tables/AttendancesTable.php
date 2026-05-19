<?php

namespace App\Filament\Admin\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\ExportAction;
use App\Filament\Exports\AttendanceExporter;
use Filament\Forms\Components\Select;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.name')
                    ->label('Nama Pegawai')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('attendance_date')
                    ->label('Tanggal Absensi')
                    ->date()
                    ->sortable(),
                TextColumn::make('check_in')
                    ->label('Jam Masuk')
                    ->time()
                    ->sortable(),
                TextColumn::make('check_out')
                    ->label('Jam Pulang')
                    ->time()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status'),
                TextColumn::make('work_hours')
                    ->label('Jam Kerja')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('source')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])

            ->toolbarActions([

                ExportAction::make()
                    ->label('Export')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->exporter(AttendanceExporter::class),

                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),

            ]);
    }
}
