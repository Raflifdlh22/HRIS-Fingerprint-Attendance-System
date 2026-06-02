<?php

namespace App\Filament\Admin\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\ExportAction;
use App\Filament\Exports\AttendanceExporter;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;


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
                    ->label('Sumber')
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
                SelectFilter::make('employee_id')
                    ->label('Pegawai')
                    ->relationship('employee', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->options([
                        'present' => 'Hadir',
                        'late' => 'Terlambat',
                        'absent' => 'Tidak Hadir',
                    ]),

                SelectFilter::make('source')
                    ->options([
                        'fingerprint' => 'Fingerprint',
                        'manual' => 'Manual',
                    ]),

                Filter::make('attendance_date')
                    ->form([

                        DatePicker::make('from')
                            ->label('Dari Tanggal'),

                        DatePicker::make('until')
                            ->label('Sampai Tanggal'),

                    ])

                    ->query(function ($query, array $data) {

                        return $query
                            ->when(
                                $data['from'],
                                fn($query) =>
                                $query->whereDate(
                                    'attendance_date',
                                    '>=',
                                    $data['from']
                                )
                            )

                            ->when(
                                $data['until'],
                                fn($query) =>
                                $query->whereDate(
                                    'attendance_date',
                                    '<=',
                                    $data['until']
                                )
                            );
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])

            ->toolbarActions([
                Action::make('exportPdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('primary')
                    ->url(fn () => route('attendance.pdf',['month' => now()->month]))
                    ->openUrlInNewTab(),

                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
