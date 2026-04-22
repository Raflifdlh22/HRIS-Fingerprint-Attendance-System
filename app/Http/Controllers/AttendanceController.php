<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Employee;
use App\Models\Attendance;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function importFromJson()
    {
        $path = storage_path('app/fingerprint_logs.json');

        if (!file_exists($path)) {
            return response()->json(['error' => 'File JSON not found'], 404);
        }

        $json = file_get_contents($path);
        $logs = json_decode($json, true);

        return response()->json([
            'status' => 'success',
            'total_logs' => count($logs),
            'data' => $logs
        ]);

        foreach ($logs as $log) {

            $employee = Employee::where('fingerprint_id', $log['fingerprint_id'])->first();

            if (!$employee) continue;

            $date = date('Y-m-d', strtotime($log['timestamp']));
            $time = date('H:i:s', strtotime($log['timestamp']));

            $attendance = Attendance::where('employee_id', $employee->id)
                ->where('attendance_date', $date)
                ->first();

            if (!$attendance) {

                Attendance::create([
                    'employee_id' => $employee->id,
                    'attendance_date' => $date,
                    'check_in' => $time,
                    'source' => 'json'
                ]);
            } else {

                if (!$attendance->check_out) {
                    $attendance->update([
                        'check_out' => $time
                    ]);
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data JSON berhasil diproses'
        ]);
    }

    public function exportMonthly($month)
    {
        return Excel::download(new AttendanceExport($month), "attendance_report_{$month}.xlsx");
    }
}
