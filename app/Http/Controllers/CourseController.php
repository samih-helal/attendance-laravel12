<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Lecture;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::where('department_id', $request->session()->get('user.department_id'))
            ->with(['sections' => fn ($q) => $q->withCount('students')->orderBy('name')])
            ->withCount(['sections', 'lectures', 'students'])
            ->orderBy('title')
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        Course::create($request->validated() + [
            'department_id' => $request->session()->get('user.department_id'),
        ]);

        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);

        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $course->update($request->validated());

        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    /**
     * Refused while students are enrolled (students are never deleted implicitly).
     * Otherwise the course is removed with its sections, lectures, attendance and exams
     * in one transaction, children first, so no foreign key error can occur.
     */
    public function destroy(Request $request, Course $course)
    {
        abort_unless($request->user()->isManager(), 403);
        $this->authorizeCourse($request, $course);

        $sectionIds = $course->sections()->pluck('id');
        $studentCount = Student::whereIn('section_id', $sectionIds)->count();

        if ($studentCount > 0) {
            return back()->with('error', "Cannot delete this course: {$studentCount} student(s) are enrolled in its sections. Move or delete them first.");
        }

        DB::transaction(function () use ($course, $sectionIds) {
            $lectureIds = Lecture::where('course_id', $course->id)->orWhereIn('section_id', $sectionIds)->pluck('id');

            Attendance::whereIn('lecture_id', $lectureIds)->delete();
            Lecture::whereIn('id', $lectureIds)->delete();
            Exam::where('course_id', $course->id)->orWhereIn('section_id', $sectionIds)->delete();
            Section::whereIn('id', $sectionIds)->delete();
            $course->delete();
        });

        return redirect()->route('courses.index')->with('success', 'Course deleted with its sections, lectures and exams.');
    }

    /**
     * Add a section to a course (department ownership is checked in StoreSectionRequest).
     */
    public function storeSection(StoreSectionRequest $request, Course $course)
    {
        $course->sections()->create($request->validated() + [
            'department_id' => $course->department_id,
        ]);

        return redirect()->route('courses.index')->with('success', 'Section added successfully.');
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        abort_unless($course->department_id === $request->session()->get('user.department_id'), 403);
    }
}
