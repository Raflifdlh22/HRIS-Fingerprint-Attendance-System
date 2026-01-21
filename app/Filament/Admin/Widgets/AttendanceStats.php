<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Attendance;
use App\Models\Employee;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use illuminate\Support\Carbon;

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
        $absentToday = $totalEmployees - $presentToday - $lateToday;

        return [
            Stat::make('Total Employees', $totalEmployees)
                ->icon('heroicon-o-user-group'),

            Stat::make('Present Today', $presentToday)
                ->description($today->format('d M Y'))
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Late Today', $lateToday)
                ->icon('heroicon-o-clock')
                ->color('warning'),

            Stat::make('Absent Today', $absentToday > 0 ? $absentToday : 0)
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
