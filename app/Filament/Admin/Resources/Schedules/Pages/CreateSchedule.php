<?php

namespace App\Filament\Admin\Resources\Schedules\Pages;

use App\Filament\Admin\Resources\Schedules\ScheduleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSchedule extends CreateRecord
{
    protected static string $resource = ScheduleResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $employeeId = $data['employee_id'];
        $shiftId = $data['shift_type_id'];
        $month = $data['month'];
        $year = $data['year'];

        $days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        for ($i = 1; $i <= $days; $i++) {

            \App\Models\Schedule::create([
                'employee_id' => $employeeId,
                'shift_type_id' => $shiftId,
                'work_date' => date('Y-m-d', strtotime("$year-$month-$i")),
            ]);
        }

        // return dummy (biar Filament tidak error)
        return new \App\Models\Schedule();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
