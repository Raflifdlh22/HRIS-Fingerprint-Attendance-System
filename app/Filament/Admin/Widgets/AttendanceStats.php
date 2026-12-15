<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Attendance;
use App\Models\Employee;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class AttendanceStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = Carbon::today();

        $totalEmployees = Employee::where('status', 'active')->count();
        $presentToday = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'present')
            ->count();
        $lateToday = Attendance::whereDate('attendance_date', $today)
            ->where('status', 'late')
            ->count();
        $absentToday = max(
            $totalEmployees - $presentToday - $lateToday,
            0
        );

        return [
            Stat::make('Total Pegawai', $totalEmployees)
                ->description('Jumlah pegawai aktif di perusahaan')
                ->descriptionIcon('heroicon-o-users')
                ->icon('heroicon-o-user-group')
                ->color('primary')
                ->chart([7, 10, 12, 15, 18, 20, 22]),

            Stat::make('Hadir Hari ini', $presentToday)
                ->description('Pegawai aktif perusahaan')
                ->descriptionIcon('heroicon-m-check-badge')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->chart([15, 18, 20, 25, 22, 28, 30]),

            Stat::make('Terlambat', $lateToday)
                ->description('Pegawai terlambat masuk')
                ->descriptionIcon('heroicon-m-clock')
                ->icon('heroicon-o-clock')
                ->color('warning')
                ->chart([2, 3, 1, 5, 2, 4, 3]),

            Stat::make('Tidak Hadir', $absentToday)
                ->description('Belum melakukan absensi')
                ->descriptionIcon('heroicon-m-x-circle')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->chart([5, 4, 6, 3, 7, 2, 1]),
        ];
    }
}
