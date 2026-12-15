<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecordAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use App\Models\Attendance;
use App\Models\AttendanceDay;
use App\Models\Lecture;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Bulk upsert attendance for a lecture. Existing records are updated,
     * which also covers edits within the 24-hour window (managers: any time).
     */
    public function store(RecordAttendanceRequest $request, Lecture $lecture)
    {
        $this->authorizeLectureAccess($request, $lecture);

        foreach ($request->validated('attendance') as $row) {
            $existing = Attendance::where('lecture_id', $lecture->id)
                ->where('student_id', $row['student_id'])
                ->first();

            if ($existing && ! $existing->canBeEditedBy($request->user())) {
                continue; // 24-hour edit window has passed; silently skip
            }

            Attendance::updateOrCreate(
                [
                    'lecture_id' => $lecture->id,
                    'student_id' => $row['student_id'],
                ],
                [
                    'attendance_date' => $lecture->lecture_date,
                    'status' => $row['status'],
                    'notes' => $row['notes'] ?? null,
                    'recorded_at' => now(),
                ]
            );
        }

        // Make sure this date is listed in the attendance-days history.
        AttendanceDay::firstOrStart(
            $lecture->section->department_id,
            $lecture->lecture_date->toDateString(),
            $request->session()->get('user.id'),
        );

        return back()->with('success', 'Attendance saved.');
    }

    /**
     * Edit form for a single attendance record.
     */
    public function edit(Request $request, Attendance $attendance): View
    {
        $attendance->load(['student', 'lecture.section', 'lecture.course']);
        $this->authorizeLectureAccess($request, $attendance->lecture);
        abort_unless($attendance->canBeEditedBy($request->user()), 403, 'The 24-hour edit window has passed.');

        return view('attendance.edit', compact('attendance'));
    }

    /**
     * Edit a single attendance record — employees within 24 hours, managers any time.
     */
    public function update(UpdateAttendanceRequest $request, Attendance $attendance)
    {
        abort_unless($attendance->canBeEditedBy($request->user()), 403, 'The 24-hour edit window has passed.');

        $lecture = $attendance->lecture()->with('section')->firstOrFail();
        $this->authorizeLectureAccess($request, $lecture);

        $validated = $request->validated();

        $attendance->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()
            ->route('attendance.days.show', $lecture->lecture_date->toDateString())
            ->with('success', 'Attendance updated.');
    }

    /**
     * Manager: delete one attendance record.
     */
    public function destroy(Request $request, Attendance $attendance)
    {
        abort_unless($request->user()->isManager(), 403);

        $lecture = $attendance->lecture()->with('section')->firstOrFail();
        $this->authorizeLectureAccess($request, $lecture);

        $attendance->delete();

        return back()->with('success', 'Attendance record deleted.');
    }

    /**
     * Manager: clear all attendance of one lecture (after which the lecture itself can be deleted).
     */
    public function destroyForLecture(Request $request, Lecture $lecture)
    {
        abort_unless($request->user()->isManager(), 403);
        $this->authorizeLectureAccess($request, $lecture);

        $count = $lecture->attendance()->delete();

        return back()->with('success', "{$count} attendance record(s) deleted.");
    }

    private function authorizeLectureAccess(Request $request, Lecture $lecture): void
    {
        $lecture->loadMissing('section');

        abort_unless($request->user()->belongsToDepartment($lecture->section?->department_id), 403);
    }
}
