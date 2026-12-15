<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $departmentId = $request->session()->get('user.department_id');
        $search = trim((string) $request->input('q'));

        $students = Student::where('department_id', $departmentId)
            ->with('section.course')
            ->withCount('attendance')
            ->when($request->filled('section_id'), fn ($q) => $q->where('section_id', $request->integer('section_id')))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('student_number', 'like', "%{$search}%")))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'sections' => $this->departmentSections($departmentId),
        ]);
    }

    public function create(Request $request): View
    {
        return view('students.create', [
            'sections' => $this->departmentSections($request->session()->get('user.department_id')),
        ]);
    }

    public function store(StoreStudentRequest $request)
    {
        Student::create($request->validated() + [
            'department_id' => $request->session()->get('user.department_id'),
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function edit(Request $request, Student $student): View
    {
        $this->authorizeStudent($request, $student);

        return view('students.edit', [
            'student' => $student,
            'sections' => $this->departmentSections($request->session()->get('user.department_id')),
        ]);
    }

    /**
     * Moving a student to another section keeps their past attendance (it belongs to past lectures).
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    /**
     * Deletes the student's attendance records first, then the student, in one transaction.
     */
    public function destroy(Request $request, Student $student)
    {
        abort_unless($request->user()->isManager(), 403);
        $this->authorizeStudent($request, $student);

        $deletedRecords = DB::transaction(function () use ($student) {
            $count = $student->attendance()->delete();
            $student->delete();

            return $count;
        });

        return redirect()->route('students.index')
            ->with('success', "Student deleted with {$deletedRecords} attendance record(s).");
    }

    private function departmentSections(?int $departmentId)
    {
        return Section::where('department_id', $departmentId)->with('course')->orderBy('name')->get();
    }

    private function authorizeStudent(Request $request, Student $student): void
    {
        abort_unless($student->department_id === $request->session()->get('user.department_id'), 403);
    }
}
