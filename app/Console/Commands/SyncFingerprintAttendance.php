<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FingerprintService;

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
            // Cek koneksi ke JSON Hosting
            $this->info('📡 Fetching data from JSON Hosting...');
            $logs = $service->getLogs();
            
            if ($logs->isEmpty()) {
                $this->error('❌ No data found from JSON Hosting!');
                return 1;
            }

            $this->info('✅ Found ' . $logs->count() . ' logs');
            $this->newLine();

            // Tampilkan sample data
            $this->info('📋 Sample data:');
            $this->table(
                ['User ID', 'Timestamp'],
                $logs->take(5)->map(function ($log) {
                    return [$log['user_id'], $log['timestamp']];
                })->toArray()
            );
            $this->newLine();

            // Sync data
            $this->info('👥 Syncing users...');
            $usersSynced = $service->syncUsers();
            $this->info('✅ ' . $usersSynced . ' users synced');
            $this->newLine();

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
                    ['Total Employees', \App\Models\Employee::count()],
                    ['Total Attendances', \App\Models\Attendance::count()],
                ]
            );

            $this->newLine();
            $this->info('🎉 Sync completed successfully!');

            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
            
            \Log::error('Sync fingerprint error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return 1;
        }
    }
}