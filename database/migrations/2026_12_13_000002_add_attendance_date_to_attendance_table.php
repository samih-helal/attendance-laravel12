<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->date('attendance_date')->nullable()->after('student_id');
            $table->index('attendance_date');
        });

        // Backfill existing records with their lecture's date.
        DB::table('attendance')->update([
            'attendance_date' => DB::raw('(SELECT lecture_date FROM lectures WHERE lectures.id = attendance.lecture_id)'),
        ]);

        // Register every date that already has attendance in the attendance-days history.
        $days = DB::table('attendance')
            ->join('lectures', 'attendance.lecture_id', '=', 'lectures.id')
            ->join('sections', 'lectures.section_id', '=', 'sections.id')
            ->select('sections.department_id', 'lectures.lecture_date')
            ->distinct()
            ->get();

        foreach ($days as $day) {
            DB::table('attendance_days')->insertOrIgnore([
                'department_id' => $day->department_id,
                'attendance_date' => $day->lecture_date,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->dropIndex(['attendance_date']);
            $table->dropColumn('attendance_date');
        });
    }
};
