<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FingerprintService;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Support\Facades\Log;

class SyncFingerprint extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-fingerprint';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync fingerprint data from JSON Hosting to database';

    /**
     * Execute the console command.
     */
    public function handle(FingerprintService $service)
    {
        $this->info('🔄 Starting fingerprint sync...');
        $this->newLine();

        try {
            // Cek data dari JSON Hosting
            $this->info('📡 Fetching data from JSON Hosting...');
            $logs = $service->getLogs();
            
            if ($logs->isEmpty()) {
                $this->error('❌ No data found from JSON Hosting or local file!');
                $this->info('💡 Tips:');
                $this->info('  1. Check your internet connection');
                $this->info('  2. Create file storage/fingerprint/logs.json as fallback');
                return 1;
            }

            $this->info('✅ Found ' . $logs->count() . ' logs');
            $this->newLine();

            // Tampilkan sample data
            $this->info('📋 Sample data:');
            $sampleData = $logs->take(5)->map(function ($log) {
                return [$log['user_id'], $log['timestamp']];
            })->toArray();
            
            if (empty($sampleData)) {
                $this->warn('No sample data to display');
            } else {
                $this->table(['User ID', 'Timestamp'], $sampleData);
            }
            $this->newLine();

            // Sync users
            $this->info('👥 Syncing users...');
            $usersSynced = $service->syncUsers();
            $this->info('✅ ' . $usersSynced . ' users synced');
            $this->newLine();

            // Sync attendance
            $this->info('📊 Syncing attendance...');
            $attendanceSynced = $service->syncAttendance();
            $this->info('✅ ' . $attendanceSynced . ' attendance records synced');
            $this->newLine();

            // Summary
            $this->info('📊 Summary:');
            $this->table(
                ['Item', 'Count'],
                [
                    ['Users Synced', $usersSynced],
                    ['Attendance Synced', $attendanceSynced],
                    ['Total Employees', Employee::count()],
                    ['Total Attendances', Attendance::count()],
                ]
            );

            $this->newLine();
            $this->info('🎉 Sync completed successfully!');

            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
            
            Log::error('Sync fingerprint error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return 1;
        }
    }
}