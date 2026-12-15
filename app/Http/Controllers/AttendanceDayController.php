<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyAttendanceDayRequest;
use App\Http\Requests\StartAttendanceDayRequest;
use App\Http\Requests\ViewAttendanceDayRequest;
use App\Models\Attendance;
use App\Models\AttendanceDay;
use App\Models\Lecture;
use App\Models\Student;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceDayController extends Controller
{
    /**
     * Archive of previous attendance days. The date picker submits ?date=
     * here and is redirected to that day's page.
     */
    public function index(ViewAttendanceDayRequest $request)
    {
        if ($request->filled('date')) {
            return redirect()->route('attendance.days.show', $request->validated('date'));
        }

        $departmentId = $request->session()->get('user.department_id');

        $days = AttendanceDay::where('department_id', $departmentId)
            ->with('starter')
            ->orderByDesc('attendance_date')
            ->paginate(15);

        $dates = $days->getCollection()->map(fn (AttendanceDay $day) => $day->attendance_date->toDateString());

        $attendanceStats = Attendance::query()
            ->whereHas('lecture.section', fn ($q) => $q->where('department_id', $departmentId))
            ->whereIn(DB::raw('DATE(attendance_date)'), $dates)
            ->selectRaw("DATE(attendance_date) as day, COUNT(*) as recorded, SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absences")
            ->groupByRaw('DATE(attendance_date)')
            ->get()
            ->keyBy('day');

        $lectureCounts = Lecture::query()
            ->whereHas('section', fn ($q) => $q->where('department_id', $departmentId))
            ->whereIn(DB::raw('DATE(lecture_date)'), $dates)
            ->selectRaw('DATE(lecture_date) as day, COUNT(*) as total')
            ->groupByRaw('DATE(lecture_date)')
            ->pluck('total', 'day');

        return view('attendance_days.index', compact('days', 'attendanceStats', 'lectureCounts'));
    }

    /**
     * "Start new day": creates the day for the chosen date (default today).
     * If the day already exists it is opened as-is, never overwritten.
     */
    public function start(StartAttendanceDayRequest $request)
    {
        $day = AttendanceDay::firstOrStart(
            $request->session()->get('user.department_id'),
            $request->validated('date'),
            $request->session()->get('user.id'),
        );

        return redirect()
            ->route('attendance.days.show', $day->attendance_date->toDateString())
            ->with('success', $day->wasRecentlyCreated
                ? 'New attendance day started.'
                : 'This day was already started; showing its records.');
    }

    /**
     * One day's lectures and attendance records (date comes from the URL).
     */
    public function show(ViewAttendanceDayRequest $request, string $date)
    {
        $departmentId = $request->session()->get('user.department_id');
        $inDepartment = fn ($q) => $q->where('department_id', $departmentId);

        $day = AttendanceDay::where('department_id', $departmentId)
            ->whereDate('attendance_date', $date)
            ->with('starter')
            ->first();

        $lectures = Lecture::with(['section', 'course', 'instructor'])
            ->withCount('attendance')
            ->whereHas('section', $inDepartment)
            ->whereDate('lecture_date', $date)
            ->orderBy('lecture_time')
            ->get();

        $enrolledBySection = Student::whereIn('section_id', $lectures->pluck('section_id')->unique())
            ->selectRaw('section_id, COUNT(*) as total')
            ->groupBy('section_id')
            ->pluck('total', 'section_id');

        $records = Attendance::with(['student', 'lecture'])
            ->whereHas('lecture.section', $inDepartment)
            ->whereDate('attendance_date', $date)
            ->orderBy('lecture_id')
            ->get();

        $previousDay = AttendanceDay::where('department_id', $departmentId)
            ->whereDate('attendance_date', '<', $date)
            ->orderByDesc('attendance_date')
            ->first();

        $nextDay = AttendanceDay::where('department_id', $departmentId)
            ->whereDate('attendance_date', '>', $date)
            ->whereDate('attendance_date', '<=', today()->toDateString())
            ->orderBy('attendance_date')
            ->first();

        return view('attendance_days.show', [
            'date' => Carbon::parse($date),
            'day' => $day,
            'lectures' => $lectures,
            'enrolledBySection' => $enrolledBySection,
            'records' => $records,
            'previousDay' => $previousDay,
            'nextDay' => $nextDay,
        ]);
    }

    /**
     * Manager: delete a whole day — its attendance records, then its lectures,
     * then the day entry, all in one transaction.
     */
    public function destroy(DestroyAttendanceDayRequest $request, string $date)
    {
        $departmentId = $request->session()->get('user.department_id');

        [$lectureCount, $recordCount] = DB::transaction(function () use ($departmentId, $date) {
            $lectureIds = Lecture::whereHas('section', fn ($q) => $q->where('department_id', $departmentId))
                ->whereDate('lecture_date', $date)
                ->pluck('id');

            $records = Attendance::whereIn('lecture_id', $lectureIds)->delete();
            $lectures = Lecture::whereIn('id', $lectureIds)->delete();
            AttendanceDay::where('department_id', $departmentId)->whereDate('attendance_date', $date)->delete();

            return [$lectures, $records];
        });

        return redirect()->route('attendance.days.index')
            ->with('success', "Day {$date} deleted ({$lectureCount} lecture(s), {$recordCount} attendance record(s)).");
    }
}
