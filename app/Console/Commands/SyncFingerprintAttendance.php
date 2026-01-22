<?php

namespace App\Console\Commands;

use App\Models\FingerprintService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncFingerprintAttendance extends Command
{
    protected $signature = 'app:sync-fingerprint-attendance';
    protected $description = 'Sync attendance data from fingerprint device';

    public function handle()
    {
        $this->info('Starting fingerprint attendance sync...');

        try {
            $fingerprintService = new FingerprintService();
            $result = $fingerprintService->syncAttendanceToDatabase();

            $this->info("Successfully processed {$result['processed']} records");

            if (!empty($result['errors'])) {
                $this->warn("Errors encountered:");
                foreach ($result['errors'] as $error) {
                    $this->error($error);
                    Log::error('Fingerprint sync error: ' . $error);
                }
            }
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            Log::error('Fingerprint sync failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
