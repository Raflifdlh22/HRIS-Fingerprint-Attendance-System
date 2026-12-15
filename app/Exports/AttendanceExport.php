<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, WithHeadings
{
    protected $month;

    public function __construct($month)
    {
        $this->month = $month;
    }

    public function collection()
    {
        return DB::table('attendances')
            ->join('employees', 'employees.id', '=', 'attendances.employee_id')
            ->select(
                'employees.name',
                DB::raw('COUNT(*) as total_hadir'),
                DB::raw("SUM(CASE WHEN status = 'Terlambat' THEN 1 ELSE 0 END) as total_terlambat"),
                DB::raw("SUM(CASE WHEN status = 'Tepat Waktu' THEN 1 ELSE 0 END) as total_tepat_waktu"),
                DB::raw("SUM(work_hours) as total_jam_kerja")
            )
            ->whereMonth('attendance_date', $this->month)
            ->groupBy('employees.name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Karyawan',
            'Total Hadir',
            'Total Terlambat',
            'Tepat Waktu',
            'Total Jam Kerja'
        ];
    }
}
