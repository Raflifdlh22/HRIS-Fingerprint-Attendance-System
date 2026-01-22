<?php

namespace App\Services;

use App\Models\FingerprintDevice;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class FingerprintService
{
    protected $client;
    protected $device;

    public function __construct(FingerprintDevice $device = null)
    {
        $this->client = new Client([
            'timeout' => 30,
            'verify' => false, // Untuk development saja
        ]);

        if ($device) {
            $this->device = $device;
        } else {
            $this->device = FingerprintDevice::where('status', 'active')->first();
        }
    }

    /**
     * Get attendance data from fingerprint device
     */
    public function fetchAttendanceData($startDate = null, $endDate = null)
    {
        if (!$this->device) {
            throw new \Exception('No active fingerprint device found');
        }

        try {
            // API endpoint untuk X-1200 (sesuaikan dengan manual device)
            $url = $this->device->api_endpoint ?? "http://{$this->device->ip_address}:{$this->device->port}/cgi-bin/record.cgi";

            $response = $this->client->request('GET', $url, [
                'auth' => [
                    $this->device->username ?? 'admin',
                    $this->device->password ?? 'admin'
                ],
                'query' => [
                    'action' => 'getattendance',
                    'start' => $startDate ?? date('Y-m-d'),
                    'end' => $endDate ?? date('Y-m-d'),
                ]
            ]);

            $data = $response->getBody()->getContents();

            // Parse data XML/JSON dari device
            return $this->parseAttendanceData($data);
        } catch (RequestException $e) {
            Log::error('Fingerprint API Error: ' . $e->getMessage());
            throw new \Exception('Failed to connect to fingerprint device: ' . $e->getMessage());
        }
    }

    /**
     * Parse data dari device X-1200
     */
    private function parseAttendanceData($rawData)
    {
        // Format data dari X-1200 biasanya CSV atau XML
        // Sesuaikan dengan format output device Anda

        $attendanceRecords = [];

        // Contoh parsing CSV format:
        $lines = explode("\n", trim($rawData));

        foreach ($lines as $line) {
            if (empty($line)) continue;

            $parts = explode(',', $line);

            if (count($parts) >= 3) {
                $attendanceRecords[] = [
                    'fingerprint_id' => trim($parts[0]), // User ID dari fingerprint
                    'attendance_time' => trim($parts[1]), // Waktu: YYYY-MM-DD HH:MM:SS
                    'type' => trim($parts[2]), // 0 = Check-in, 1 = Check-out
                ];
            }
        }

        return $attendanceRecords;
    }

    /**
     * Sync attendance data to database
     */
    public function syncAttendanceToDatabase()
    {
        $attendanceData = $this->fetchAttendanceData();

        $processed = 0;
        $errors = [];

        foreach ($attendanceData as $record) {
            try {
                // Cari employee berdasarkan fingerprint_id
                $employee = \App\Models\Employee::where('fingerprint_id', $record['fingerprint_id'])->first();

                if (!$employee) {
                    $errors[] = "Employee not found for fingerprint ID: {$record['fingerprint_id']}";
                    continue;
                }

                $attendanceTime = \Carbon\Carbon::parse($record['attendance_time']);
                $attendanceDate = $attendanceTime->toDateString();

                // Cek apakah attendance sudah ada
                $attendance = \App\Models\Attendance::firstOrNew([
                    'employee_id' => $employee->id,
                    'attendance_date' => $attendanceDate,
                ]);

                // Set check-in atau check-out
                if ($record['type'] == 0) { // Check-in
                    $attendance->check_in = $attendanceTime->toTimeString();
                } elseif ($record['type'] == 1) { // Check-out
                    $attendance->check_out = $attendanceTime->toTimeString();

                    // Hitung jam kerja jika ada check-in
                    if ($attendance->check_in) {
                        $checkIn = \Carbon\Carbon::parse($attendance->attendance_date . ' ' . $attendance->check_in);
                        $checkOut = \Carbon\Carbon::parse($attendance->attendance_date . ' ' . $attendance->check_out);
                        $workHours = $checkOut->diffInHours($checkIn, true);
                        $attendance->work_hours = round($workHours, 2);
                    }
                }

                $attendance->source = 'fingerprint';
                $attendance->save();

                $processed++;
            } catch (\Exception $e) {
                $errors[] = "Error processing record: " . $e->getMessage();
            }
        }

        return [
            'processed' => $processed,
            'errors' => $errors,
        ];
    }

    /**
     * Test connection to device
     */
    public function testConnection()
    {
        try {
            $url = "http://{$this->device->ip_address}:{$this->device->port}/cgi-bin/test.cgi";

            $response = $this->client->request('GET', $url, [
                'auth' => [
                    $this->device->username ?? 'admin',
                    $this->device->password ?? 'admin'
                ],
                'timeout' => 10
            ]);

            return $response->getStatusCode() === 200;
        } catch (RequestException $e) {
            return false;
        }
    }
}
