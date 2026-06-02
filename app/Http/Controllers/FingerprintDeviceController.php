<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use MehediJaman\LaravelZkteco\LaravelZkteco;

class FingerprintDeviceController extends Controller
{
    public function testConnection()
    {
        try {

            $zk = new LaravelZkteco('192.168.5.141', 4370);

            if ($zk->connect()) {

                $device = $zk->deviceName();

                $zk->disconnect();

                return response()->json([
                    'status' => 'success',
                    'device' => $device
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal connect'
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);
        }
    }
}