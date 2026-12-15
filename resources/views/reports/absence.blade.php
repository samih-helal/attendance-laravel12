@extends('layouts.app')

@section('title', 'تقرير الغيابات')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1">تقرير الغيابات</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('lectures.index') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">التقارير</li>
                </ol>
            </nav>
        </div>
        <span class="badge bg-danger fs-6">نسبة التحذير: {{ $threshold }}%</span>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-funnel me-2"></i>تصفية التقرير</div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.absence') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">الشعبة</label>
                <select name="section_id" class="form-select">
                    <option value="">كل الشعب</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" @selected(request('section_id') == $section->id)>
                            {{ $section->name }} — {{ $section->course->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">المقرر</label>
                <select name="course_id" class="form-select">
                    <option value="">كل المقررات</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-funnel me-2"></i> تصفية
                </button>
            </div>
        </form>
    </div>
</div>

@if($flagged->isNotEmpty())
<div class="alert alert-warning alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>{{ $flagged->count() }}</strong> طالب يتجاوز نسبة التحذير {{ $threshold }}% في الغيابات.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-file-earmark-bar-graph me-2"></i>ملخص الغيابات</span>
        <span class="badge bg-light text-dark">{{ $report->count() }} طالب</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>اسم الطالب</th>
                    <th>الرقم الجامعي</th>
                    <th>الشعبة</th>
                    <th class="text-center">المسجل</th>
                    <th class="text-center">غائب</th>
                    <th class="text-center">معذور</th>
                    <th class="text-center">نسبة الغياب</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report as $row)
                <tr class="{{ $row['exceeds'] ? 'table-danger' : '' }}">
                    <td class="fw-semibold">{{ $row['student']->name }}</td>
                    <td>{{ $row['student']->student_number }}</td>
                    <td>{{ $row['student']->section->name ?? '—' }}</td>
                    <td class="text-center">{{ $row['recorded'] }}</td>
                    <td class="text-center">{{ $row['absences'] }}</td>
                    <td class="text-center">{{ $row['excused'] }}</td>
                    <td class="text-center fw-bold">{{ $row['percentage'] }}%</td>
                    <td>
                        @if($row['exceeds'])
                            <span class="badge badge-absent">تحذير</span>
                        @else
                            <span class="badge badge-present">جيد</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">لا توجد بيانات.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
