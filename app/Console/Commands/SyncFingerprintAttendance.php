<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Services\FingerprintService;

class SyncFingerprintAttendance extends Command
{
    protected $signature = 'app:sync-fingerprint';

    protected $description = 'Sync fingerprint users and attendance';

    public function handle(
        FingerprintService $service
    ) {
        $this->info('=================================');
        $this->info('Starting fingerprint sync...');
        $this->info('=================================');

        try {

            // =========================
            // SYNC USERS
            // =========================
            $users = $service->syncUsers();

            $this->info("Users synced: {$users}");

            // =========================
            // SYNC ATTENDANCE
            // =========================
            $attendance = $service->syncAttendance();

            $this->info("Attendance synced: {$attendance}");

            $this->info('=================================');
            $this->info('Fingerprint sync completed');
            $this->info('=================================');
        } catch (\Exception $e) {

            $this->error('Sync failed!');
            $this->error($e->getMessage());

            Log::error(
                'Fingerprint sync failed: '
                    . $e->getMessage()
            );

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
