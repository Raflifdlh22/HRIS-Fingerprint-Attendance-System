<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

class FingerprintService
{
    protected string $baseUrl = 'http://192.168.5.103:8001';

    // =========================================
    // GET USERS FROM PYTHON API
    // =========================================
    public function getUsers()
    {
        return collect(
            Http::get(
                $this->baseUrl . '/list-users'
            )->json()
        );
    }

    // =========================================
    // GET LOGS FROM PYTHON API
    // =========================================
    public function getLogs()
    {
        return collect(
            Http::get(
                $this->baseUrl . '/list-logs'
            )->json()
        );
    }

    // =========================================
    // SYNC USERS
    // =========================================
    public function syncUsers()
    {
        $users = $this->getUsers();

        foreach ($users as $user) {

            Employee::updateOrCreate(
                [
                    'fingerprint_id' => (string) $user['user_id']
                ],
                [
                    'name' => $user['name'],
                    'status' => 'active',
                ]
            );
        }

        return count($users);
    }

    // =========================================
    // SYNC ATTENDANCE
    // =========================================
    public function syncAttendance()
    {
        $logs = $this->getLogs();

        // HAPUS DATA LAMA FINGERPRINT
        Attendance::where('source', 'fingerprint')->delete();

        // GROUP BY USER + DATE
        $groupedLogs = $logs->groupBy(function ($log) {

            $date = Carbon::parse(
                $log['timestamp']
            )->format('Y-m-d');

            return $log['user_id'] . '_' . $date;
        });

        foreach ($groupedLogs as $group) {

            $sorted = $group
                ->sortBy('timestamp')
                ->values();

            $firstLog = $sorted->first();
            $lastLog = $sorted->last();

            $employee = Employee::where(
                'fingerprint_id',
                (string) $firstLog['user_id']
            )->first();

            if (!$employee) {
                continue;
            }

            $date = Carbon::parse(
                $firstLog['timestamp']
            )->format('Y-m-d');

            $checkIn = Carbon::parse(
                $firstLog['timestamp']
            )->format('H:i:s');

            // CHECK OUT
            $checkOut = $sorted->count() > 1
                ? Carbon::parse(
                    $lastLog['timestamp']
                )->format('H:i:s')
                : null;

            // WORK HOURS
            $workHours = null;

            if ($checkOut) {

                $workHours =
                    Carbon::parse($checkIn)
                    ->diffInMinutes(
                        Carbon::parse($checkOut)
                    ) / 60;
            }

            // STATUS
            $status = $checkIn > '08:00:00'
                ? 'late'
                : 'present';

            Attendance::create([
                'employee_id' => $employee->id,
                'attendance_date' => $date,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'work_hours' => $workHours,
                'status' => $status,
                'source' => 'fingerprint',
            ]);
        }

        return count($groupedLogs);
    }

    // =========================================
    // CREATE USER TO DEVICE
    // =========================================
    public function createUser(Employee $employee)
    {
        return Http::post(
            $this->baseUrl . '/add-user',
            [
                'user_id' => $employee->fingerprint_id,
                'name' => $employee->name,
            ]
        );
    }

    // =========================================
    // UPDATE USER TO DEVICE
    // =========================================
    public function updateUser(Employee $employee)
    {
        return Http::put(
            $this->baseUrl . '/update-user',
            [
                'user_id' => $employee->fingerprint_id,
                'name' => $employee->name,
            ]
        );
    }

    // =========================================
    // DELETE USER FROM DEVICE
    // =========================================
    public function deleteUser(Employee $employee)
    {
        return Http::delete(
            $this->baseUrl . '/delete-user',
            [
                'user_id' => $employee->fingerprint_id,
            ]
        );
    }
}
