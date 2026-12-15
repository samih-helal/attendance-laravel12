<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Lecture;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Manager-only absence report: per-student absence percentage across all
     * lectures in the user's department (optionally filtered by section/course).
     * Students exceeding the 25% threshold are flagged.
     */
    public function absence(Request $request): View
    {
        abort_unless($request->user()->isManager(), 403);

        $departmentId = $request->session()->get('user.department_id');
        $threshold = 25.0;

        $students = Student::where('department_id', $departmentId)
            ->when($request->filled('section_id'), fn ($q) => $q->where('section_id', $request->integer('section_id')))
            ->with('section.course')
            ->orderBy('name')
            ->get();

        // Lecture IDs in scope (department lectures, optionally filtered)
        $lectureQuery = Lecture::whereHas('section', fn ($q) => $q->where('department_id', $departmentId))
            ->when($request->filled('section_id'), fn ($q) => $q->where('section_id', $request->integer('section_id')))
            ->when($request->filled('course_id'), fn ($q) => $q->where('course_id', $request->integer('course_id')));

        $stats = Attendance::query()
            ->join('lectures', 'attendance.lecture_id', '=', 'lectures.id')
            ->join('sections', 'lectures.section_id', '=', 'sections.id')
            ->where('sections.department_id', $departmentId)
            ->when($request->filled('section_id'), fn ($q) => $q->where('lectures.section_id', $request->integer('section_id')))
            ->when($request->filled('course_id'), fn ($q) => $q->where('lectures.course_id', $request->integer('course_id')))
            ->select(
                'attendance.student_id',
                DB::raw("SUM(CASE WHEN attendance.status = 'absent' THEN 1 ELSE 0 END) as absences"),
                DB::raw("SUM(CASE WHEN attendance.status = 'excused' THEN 1 ELSE 0 END) as excused"),
                DB::raw('COUNT(*) as recorded'),
                DB::raw("SUM(CASE WHEN attendance.status != 'excused' THEN 1 ELSE 0 END) as countable")
            )
            ->groupBy('attendance.student_id')
            ->get()
            ->keyBy('student_id');

        $report = $students->map(function (Student $student) use ($stats, $threshold) {
            $s = $stats->get($student->id);
            $countable = (int) ($s->countable ?? 0);
            $absences = (int) ($s->absences ?? 0);
            $percentage = $countable > 0 ? round($absences / $countable * 100, 1) : 0.0;

            return [
                'student' => $student,
                'absences' => $absences,
                'excused' => (int) ($s->excused ?? 0),
                'recorded' => (int) ($s->recorded ?? 0),
                'percentage' => $percentage,
                'exceeds' => $percentage > $threshold,
            ];
        });

        $flagged = $report->where('exceeds', true);

        return view('reports.absence', [
            'report' => $report,
            'flagged' => $flagged,
            'threshold' => $threshold,
            'sections' => \App\Models\Section::where('department_id', $departmentId)->with('course')->orderBy('name')->get(),
            'courses' => \App\Models\Course::where('department_id', $departmentId)->orderBy('title')->get(),
        ]);
    }
}
