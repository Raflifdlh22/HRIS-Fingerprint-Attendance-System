<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class FingerprintService
{
    protected string $baseUrl;
    protected string $jsonHostingUrl;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.fingerprint.base_url', 'http://127.0.0.1:8001');
        $this->jsonHostingUrl = (string) config('services.fingerprint.json_url', '');
    }

    // =========================================
    // GET USERS FROM PYTHON API
    // =========================================
    public function getUsers()
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/list-users');
            
            if (!$response->successful()) {
                Log::error('Gagal mengambil users dari API: ' . $response->status());
                return collect([]);
            }

            return collect($response->json());
            
        } catch (\Exception $e) {
            Log::error('Error getUsers: ' . $e->getMessage());
            return collect([]);
        }
    }

    // =========================================
    // GET LOGS FROM JSON HOSTING OR LOCAL FILE
    // =========================================
    public function getLogs()
    {
        // Coba dari JSON Hosting terlebih dahulu
        $logs = $this->getLogsFromJsonHosting();
        
        if ($logs->isNotEmpty()) {
            return $logs;
        }
        
        // Fallback: Baca dari file lokal
        Log::info('Menggunakan fallback: membaca dari file lokal');
        return $this->getLogsFromLocalFile();
    }

    /**
     * Get logs from JSON Hosting API
     */
    private function getLogsFromJsonHosting()
    {
        try {
            Log::info('Mengambil data dari JSON Hosting...');
            
            $response = Http::timeout(30)->get($this->jsonHostingUrl);
            
            if (!$response->successful()) {
                Log::error('Gagal mengambil data dari JSON Hosting: ' . $response->status());
                return collect([]);
            }

            // Ambil response sebagai string
            $data = $response->body();
            
            // Decode JSON
            $decoded = json_decode($data, true);
            
            // Jika masih string, decode lagi
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            
            // Handle array dengan 2 elemen (duplikat dari JSON Hosting)
            if (is_array($decoded) && count($decoded) === 2) {
                // Ambil array pertama (keduanya sama)
                $decoded = $decoded[0];
            }
            
            // Jika array dengan 1 elemen yang merupakan string JSON
            if (is_array($decoded) && count($decoded) === 1 && is_string($decoded[0])) {
                $decoded = json_decode($decoded[0], true);
            }
            
            // Pastikan data adalah array
            if (!is_array($decoded)) {
                Log::error('Data dari JSON Hosting tidak valid');
                return collect([]);
            }
            
            // Hapus duplikat berdasarkan user_id + timestamp
            $uniqueData = collect($decoded)->unique(function ($item) {
                return $item['user_id'] . '_' . $item['timestamp'];
            })->values();
            
            Log::info('Berhasil mengambil ' . $uniqueData->count() . ' log unik dari JSON Hosting');
            
            return $uniqueData;
            
        } catch (\Exception $e) {
            Log::error('Error mengambil data dari JSON Hosting: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Get logs from local file (fallback)
     */
    private function getLogsFromLocalFile()
    {
        try {
            $path = storage_path('fingerprint/logs.json');
            
            if (!file_exists($path)) {
                Log::error('File logs.json tidak ditemukan di: ' . $path);
                return collect([]);
            }

            $content = file_get_contents($path);
            $data = json_decode($content, true);
            
            if (!is_array($data)) {
                Log::error('Data di logs.json tidak valid');
                return collect([]);
            }
            
            // Hapus duplikat
            $uniqueData = collect($data)->unique(function ($item) {
                return $item['user_id'] . '_' . $item['timestamp'];
            })->values();
            
            Log::info('Berhasil mengambil ' . $uniqueData->count() . ' log dari file lokal');
            return $uniqueData;
            
        } catch (\Exception $e) {
            Log::error('Error membaca file lokal: ' . $e->getMessage());
            return collect([]);
        }
    }

    // =========================================
    // SYNC USERS
    // =========================================
    public function syncUsers()
    {
        $logs = $this->getLogs();
        
        if ($logs->isEmpty()) {
            Log::warning('Tidak ada log untuk sync users');
            return 0;
        }

        $uniqueUserIds = $logs->pluck('user_id')->unique()->filter();
        
        Log::info('Menemukan ' . $uniqueUserIds->count() . ' user unik dari logs');
        
        $count = 0;
        foreach ($uniqueUserIds as $userId) {
            try {
                $employee = Employee::where('fingerprint_id', (string) $userId)->first();
                
                if (!$employee) {
                    Employee::create([
                        'fingerprint_id' => (string) $userId,
                        'name' => 'User ' . $userId,
                        'status' => 'active',
                        'employee_id' => 'EMP' . $userId,
                    ]);
                    $count++;
                    Log::info('User ' . $userId . ' berhasil dibuat');
                }
            } catch (\Exception $e) {
                Log::error('Gagal menyimpan user ' . $userId . ': ' . $e->getMessage());
            }
        }

        return $count;
    }

    // =========================================
    // SYNC ATTENDANCE
    // =========================================
    public function syncAttendance()
    {
        $logs = $this->getLogs();

        if ($logs->isEmpty()) {
            Log::warning('Tidak ada log untuk sync attendance');
            return 0;
        }

        // HAPUS DATA LAMA FINGERPRINT (opsional - uncomment jika ingin menghapus data lama)
        // Attendance::where('source', 'fingerprint')->delete();

        // GROUP BY USER + DATE
        $groupedLogs = $logs->groupBy(function ($log) {
            if (!isset($log['timestamp']) || !isset($log['user_id'])) {
                return null;
            }

            try {
                $date = Carbon::parse($log['timestamp'])->format('Y-m-d');
                return $log['user_id'] . '_' . $date;
            } catch (\Exception $e) {
                Log::error('Error parsing timestamp: ' . $log['timestamp']);
                return null;
            }
        })->filter();

        Log::info('Total groups: ' . $groupedLogs->count());

        foreach ($groupedLogs as $groupKey => $group) {
            try {
                $sorted = $group->sortBy('timestamp')->values();

                $firstLog = $sorted->first();
                $lastLog = $sorted->last();

                $employee = Employee::where('fingerprint_id', (string) $firstLog['user_id'])->first();

                if (!$employee) {
                    Log::warning('Employee tidak ditemukan untuk user_id: ' . $firstLog['user_id']);
                    continue;
                }

                $date = Carbon::parse($firstLog['timestamp'])->format('Y-m-d');
                $checkIn = Carbon::parse($firstLog['timestamp'])->format('H:i:s');
                
                $checkOut = $sorted->count() > 1
                    ? Carbon::parse($lastLog['timestamp'])->format('H:i:s')
                    : null;

                $workHours = null;
                if ($checkOut) {
                    $workHours = Carbon::parse($checkIn)->diffInMinutes(Carbon::parse($checkOut)) / 60;
                    $workHours = round($workHours, 2);
                }

                $status = $checkIn > '08:00:00' ? 'late' : 'present';

                Attendance::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'attendance_date' => $date,
                        'source' => 'fingerprint',
                    ],
                    [
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'work_hours' => $workHours,
                        'status' => $status,
                    ]
                );

                Log::info('Attendance saved: ' . $employee->name . ' - ' . $date);

            } catch (\Exception $e) {
                Log::error('Error processing group ' . $groupKey . ': ' . $e->getMessage());
            }
        }

        return $groupedLogs->count();
    }

    // =========================================
    // SYNC ALL (USERS + ATTENDANCE)
    // =========================================
    public function syncAll()
    {
        Log::info('Starting sync all...');
        
        $usersSynced = $this->syncUsers();
        $attendanceSynced = $this->syncAttendance();

        $result = [
            'users_synced' => $usersSynced,
            'attendance_synced' => $attendanceSynced,
        ];

        Log::info('Sync completed: ' . json_encode($result));
        
        return $result;
    }

    // =========================================
    // CREATE USER TO DEVICE (PYTHON API)
    // =========================================
    public function createUser(Employee $employee)
    {
        try {
            $response = Http::post(
                $this->baseUrl . '/add-user',
                [
                    'user_id' => $employee->fingerprint_id,
                    'name' => $employee->name,
                ]
            );
            
            if ($response->successful()) {
                Log::info('User ' . $employee->name . ' berhasil dibuat di device');
            } else {
                Log::error('Gagal create user di device: ' . $response->status());
            }
            
            return $response;
            
        } catch (\Exception $e) {
            Log::error('Error createUser: ' . $e->getMessage());
            return null;
        }
    }

    // =========================================
    // UPDATE USER TO DEVICE (PYTHON API)
    // =========================================
    public function updateUser(Employee $employee)
    {
        try {
            $response = Http::put(
                $this->baseUrl . '/update-user',
                [
                    'user_id' => $employee->fingerprint_id,
                    'name' => $employee->name,
                ]
            );
            
            if ($response->successful()) {
                Log::info('User ' . $employee->name . ' berhasil diupdate di device');
            } else {
                Log::error('Gagal update user di device: ' . $response->status());
            }
            
            return $response;
            
        } catch (\Exception $e) {
            Log::error('Error updateUser: ' . $e->getMessage());
            return null;
        }
    }

    // =========================================
    // DELETE USER FROM DEVICE (PYTHON API)
    // =========================================
    public function deleteUser(Employee $employee)
    {
        try {
            $response = Http::delete(
                $this->baseUrl . '/delete-user',
                [
                    'user_id' => $employee->fingerprint_id,
                ]
            );
            
            if ($response->successful()) {
                Log::info('User ' . $employee->name . ' berhasil dihapus dari device');
            } else {
                Log::error('Gagal delete user dari device: ' . $response->status());
            }
            
            return $response;
            
        } catch (\Exception $e) {
            Log::error('Error deleteUser: ' . $e->getMessage());
            return null;
        }
    }
}