<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\Lecture;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::firstOrCreate(['name' => 'علوم الحاسوب'], ['name_ar' => 'Computer Science']);

        $manager = User::firstOrCreate(
            ['email' => 'manager@uni.edu'],
            ['name' => 'مدير القسم', 'password' => Hash::make('password'), 'role' => 'manager', 'department_id' => $department->id]
        );
        $manager->forceFill(['role' => 'manager', 'department_id' => $department->id])->save();

        $employee = User::firstOrCreate(
            ['email' => 'employee@uni.edu'],
            ['name' => 'موظف القسم', 'password' => Hash::make('password'), 'role' => 'employee', 'department_id' => $department->id]
        );
        $employee->forceFill(['role' => 'employee', 'department_id' => $department->id])->save();

        $otherDept = Department::firstOrCreate(['name' => 'الرياضيات']);
        User::firstOrCreate(
            ['email' => 'other@uni.edu'],
            ['name' => 'موظف قسم آخر', 'password' => Hash::make('password'), 'role' => 'employee', 'department_id' => $otherDept->id]
        );

        $course = Course::firstOrCreate(['title' => 'برمجة الويب 2', 'department_id' => $department->id]);
        $section = Section::firstOrCreate(['name' => 'الشعبة أ', 'course_id' => $course->id, 'department_id' => $department->id]);

        foreach (range(1, 5) as $i) {
            Student::firstOrCreate(
                ['student_number' => "202600{$i}"],
                ['name' => "طالب تجريبي {$i}", 'section_id' => $section->id, 'department_id' => $department->id]
            );
        }

        Lecture::firstOrCreate(
            ['title' => 'مقدمة في لارافيل', 'lecture_date' => now()->toDateString(), 'lecture_time' => '10:00:00', 'section_id' => $section->id],
            ['course_id' => $course->id, 'instructor_id' => $employee->id, 'duration' => 90]
        );
    }
}
