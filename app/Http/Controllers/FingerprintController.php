<?php

namespace App\Http\Controllers;

use App\Services\FingerprintService;

class FingerprintController extends Controller
{
    // =========================================
    // SYNC USERS
    // =========================================
    public function syncUsers(
        FingerprintService $service
    ) {
        $total = $service->syncUsers();

        return response()->json([
            'status' => 'users synced',
            'total' => $total,
        ]);
    }

    // =========================================
    // SYNC ATTENDANCE LOGS
    // =========================================
    public function syncLogs(
        FingerprintService $service
    ) {
        $total = $service->syncAttendance();

        return response()->json([
            'status' => 'logs synced',
            'total' => $total,
        ]);
    }
}
