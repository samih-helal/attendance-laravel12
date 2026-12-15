<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExamRequest;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $departmentId = $request->session()->get('user.department_id');

        $exams = Exam::with(['course', 'section'])
            ->whereHas('section', fn ($q) => $q->where('department_id', $departmentId))
            ->when($request->filled('course_id'), fn ($q) => $q->where('course_id', $request->integer('course_id')))
            ->when($request->filled('section_id'), fn ($q) => $q->where('section_id', $request->integer('section_id')))
            ->orderByDesc('exam_date')
            ->orderBy('exam_time')
            ->paginate(15)
            ->withQueryString();

        return view('exams.index', ['exams' => $exams] + $this->formOptions($departmentId));
    }

    public function create(Request $request): View
    {
        return view('exams.create', $this->formOptions($request->session()->get('user.department_id')));
    }

    public function store(StoreExamRequest $request)
    {
        Exam::create($request->validated());

        return redirect()->route('exams.index')->with('success', 'Exam scheduled successfully.');
    }

    private function formOptions(?int $departmentId): array
    {
        return [
            'courses' => Course::where('department_id', $departmentId)->orderBy('title')->get(),
            'sections' => Section::where('department_id', $departmentId)->with('course')->orderBy('name')->get(),
        ];
    }
}
