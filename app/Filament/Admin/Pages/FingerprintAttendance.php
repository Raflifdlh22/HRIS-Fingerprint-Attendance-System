<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Http;

class FingerprintAttendance extends Page
{
    protected string $view = 'filament.admin.pages.fingerprint-attendance';

    protected static ?string $navigationLabel = 'Realtime Absensi';

    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-finger-print';

    protected static ?int $navigationSort = 2;
    protected static ?string $pollingInterval = '5s';

    public array $logs = [];

    public function mount(): void
    {
        $baseUrl = (string) config('services.fingerprint.base_url');

        if ($baseUrl === '') {
            $this->logs = [];
            return;
        }

        $response = Http::timeout(10)->get(rtrim($baseUrl, '/') . '/list-logs');

        if ($response->successful()) {
            $this->logs = $response->json();
        }
    }
}
