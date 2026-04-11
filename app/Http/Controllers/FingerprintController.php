<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class FingerprintController extends Controller
{
    public function getFingerprintUsers()
    {
        $path = storage_path('app/fingerprint_users.json');

        if (!file_exists($path)) {
            return response()->json(['error' => 'File JSON not found'], 404);
        }

        $json = file_get_contents($path);
        $users = json_decode($json, true);

        return response()->json([
            'status' => 'success',
            'total_users' => count($users),
            'data' => $users
        ]);
    }
}
