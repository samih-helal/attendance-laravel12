@extends('layouts.app')

@section('title', 'الامتحانات')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1"><i class="bi bi-clipboard-data me-2"></i> الامتحانات</h1>
            <p class="mb-0 opacity-75">جدول امتحانات القسم</p>
        </div>
        <a href="{{ route('exams.create') }}" class="btn btn-light text-primary fw-semibold">
            <i class="bi bi-plus-lg me-2"></i> إضافة امتحان
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('exams.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">المقرر</label>
                <select name="course_id" class="form-select">
                    <option value="">كل المقررات</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) request('course_id') === (string) $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">الشعبة</label>
                <select name="section_id" class="form-select">
                    <option value="">كل الشعب</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" @selected((string) request('section_id') === (string) $section->id)>
                            {{ $section->name }} — {{ $section->course->title ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> تصفية</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>النوع</th>
                    <th>التاريخ</th>
                    <th>الوقت</th>
                    <th>المدة</th>
                    <th>الدرجة العظمى</th>
                    <th>المقرر</th>
                    <th>الشعبة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exams as $exam)
                    <tr>
                        <td class="fw-semibold">{{ $exam->title }}</td>
                        <td>{{ \App\Models\Exam::TYPES[$exam->exam_type] ?? $exam->exam_type }}</td>
                        <td>{{ $exam->exam_date->toDateString() }}</td>
                        <td>{{ \Illuminate\Support\Str::substr($exam->exam_time, 0, 5) }}</td>
                        <td>{{ $exam->duration }} دقيقة</td>
                        <td>{{ $exam->max_score }}</td>
                        <td>{{ $exam->course->title ?? '—' }}</td>
                        <td>{{ $exam->section->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">لا توجد امتحانات.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $exams->links() }}</div>
@endsection
