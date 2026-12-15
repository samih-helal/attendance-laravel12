<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLectureRequest;
use App\Http\Requests\UpdateLectureRequest;
use App\Models\AttendanceDay;
use App\Models\Course;
use App\Models\Lecture;
use App\Models\Section;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LectureController extends Controller
{
    /**
     * Lectures are always scoped to the authenticated user's department.
     */
    private function departmentLectures(Request $request)
    {
        return Lecture::query()
            ->with(['section.course', 'course', 'instructor'])
            ->whereHas('section', fn ($q) => $q->where('department_id', $request->session()->get('user.department_id')))
            ->when($request->filled('section_id'), fn ($q) => $q->where('section_id', $request->integer('section_id')))
            ->when($request->filled('course_id'), fn ($q) => $q->where('course_id', $request->integer('course_id')))
            ->when($request->filled('instructor_id'), fn ($q) => $q->where('instructor_id', $request->integer('instructor_id')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('lecture_date', $request->date('date')))
            ->orderByDesc('lecture_date')
            ->orderByDesc('lecture_time');
    }

    public function index(Request $request): View
    {
        $departmentId = $request->session()->get('user.department_id');

        return view('lectures.index', [
            'sections' => Section::where('department_id', $departmentId)->with('course')->orderBy('name')->get(),
            'courses' => Course::where('department_id', $departmentId)->orderBy('title')->get(),
            'instructors' => User::where('department_id', $departmentId)->orderBy('name')->get(),
        ]);
    }

    /**
     * Ajax endpoint: returns the results partial for dynamic grid updates.
     */
    public function search(Request $request): View
    {
        $lectures = $this->departmentLectures($request)->paginate(15)->withQueryString();

        return view('lectures._results', compact('lectures'));
    }

    public function create(Request $request): View
    {
        return view('lectures.create', $this->formOptions($request->session()->get('user.department_id')));
    }

    public function store(StoreLectureRequest $request)
    {
        $lecture = Lecture::create($request->validated());

        return redirect()
            ->route('lectures.show', $lecture)
            ->with('success', 'Lecture created successfully.');
    }

    public function show(Request $request, Lecture $lecture): View
    {
        $this->authorizeLectureAccess($request, $lecture);

        $lecture->load(['section.students', 'course', 'instructor', 'attendance.student']);

        // Enrolled students with their existing attendance record (if any)
        $attendanceByStudent = $lecture->attendance->keyBy('student_id');

        return view('lectures.show', [
            'lecture' => $lecture,
            'students' => $lecture->section->students->sortBy('name')->values(),
            'attendanceByStudent' => $attendanceByStudent,
        ]);
    }

    public function edit(Request $request, Lecture $lecture): View
    {
        $this->authorizeLectureAccess($request, $lecture);

        return view('lectures.edit', ['lecture' => $lecture]
            + $this->formOptions($request->session()->get('user.department_id')));
    }

    /**
     * If the date changes, the lecture's attendance records move with it
     * so the attendance-days history stays correct.
     */
    public function update(UpdateLectureRequest $request, Lecture $lecture)
    {
        DB::transaction(function () use ($request, $lecture) {
            $lecture->update($request->validated());

            if ($lecture->wasChanged('lecture_date') && $lecture->attendance()->exists()) {
                $lecture->attendance()->update(['attendance_date' => $lecture->lecture_date]);

                AttendanceDay::firstOrStart(
                    $lecture->section->department_id,
                    $lecture->lecture_date->toDateString(),
                    $request->session()->get('user.id'),
                );
            }
        });

        return redirect()->route('lectures.show', $lecture)->with('success', 'Lecture updated successfully.');
    }

    public function destroy(Request $request, Lecture $lecture)
    {
        abort_unless($request->user()->isManager(), 403);
        $this->authorizeLectureAccess($request, $lecture);

        if (! $lecture->canBeDeleted()) {
            return back()->with('error', 'Cannot delete this lecture because attendance has already been recorded. Delete its attendance records first.');
        }

        DB::transaction(fn () => $lecture->delete());

        return redirect()->route('lectures.index')->with('success', 'Lecture deleted.');
    }

    private function formOptions(?int $departmentId): array
    {
        return [
            'sections' => Section::where('department_id', $departmentId)->with('course')->orderBy('name')->get(),
            'courses' => Course::where('department_id', $departmentId)->orderBy('title')->get(),
            'instructors' => User::where('department_id', $departmentId)->orderBy('name')->get(),
        ];
    }

    private function authorizeLectureAccess(Request $request, Lecture $lecture): void
    {
        $lecture->loadMissing('section');

        abort_unless(
            $request->user()->belongsToDepartment($lecture->section?->department_id),
            403
        );
    }
}
