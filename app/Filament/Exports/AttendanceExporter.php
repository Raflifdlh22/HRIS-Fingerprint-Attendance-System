<?php

namespace App\Filament\Exports;

use App\Models\Attendance;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;
use Illuminate\Database\Eloquent\Builder;

class AttendanceExporter extends Exporter
{
    protected static ?string $model = Attendance::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('employee.name')->label('Nama Karyawan'),
            ExportColumn::make('employee.department')->label('Departemen'),
            ExportColumn::make('employee.position')->label('Posisi'),
            ExportColumn::make('attendance_date')->label('Tanggal')->formatStateUsing(fn($state) => date('Y-m-d', strtotime($state))),
            ExportColumn::make('check_in')->label('Jam Masuk')->formatStateUsing(fn($state) => date('H:i:s', strtotime($state))),
            ExportColumn::make('check_out')->label('Jam Pulang')->formatStateUsing(fn($state) => date('H:i:s', strtotime($state))),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your attendance export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

    public static function modifyQuery(Builder $query): Builder
    {
        return $query->with('employee');
    }
}
