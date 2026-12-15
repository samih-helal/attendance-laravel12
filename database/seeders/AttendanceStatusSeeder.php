<?php

namespace Database\Seeders;

use App\Models\AttendanceStatus;
use Illuminate\Database\Seeder;

class AttendanceStatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach (array_keys(AttendanceStatus::LABELS) as $status) {
            AttendanceStatus::firstOrCreate(['status_name' => $status]);
        }
    }
}
