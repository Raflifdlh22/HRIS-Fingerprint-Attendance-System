<?php

namespace App\Http\Controllers;

use MehediJaman\LaravelZkteco\LaravelZkteco;

class FingerprintDeviceController extends Controller
{
    public function testConnection()
    {
        try {
            $ip = (string) config('services.fingerprint.device_ip', '127.0.0.1');
            $port = (int) config('services.fingerprint.device_port', 4370);

            $zk = new LaravelZkteco($ip, $port);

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