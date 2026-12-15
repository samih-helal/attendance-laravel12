@extends('layouts.app')

@section('title', 'الحضور — المحاضرات')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1">إدارة الحضور</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('lectures.index') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">المحاضرات</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            @include('attendance_days._start_form')
            <a href="{{ route('attendance.days.index') }}" class="btn btn-light fw-semibold">
                <i class="bi bi-clock-history me-2"></i> الأيام السابقة
            </a>
            <a href="{{ route('lectures.create') }}" class="btn btn-light text-primary fw-semibold">
                <i class="bi bi-plus-lg me-2"></i> إضافة محاضرة
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">إجمالي المحاضرات</div>
                    <div class="stat-value mt-2">{{ \App\Models\Lecture::whereHas('section', fn($q) => $q->where('department_id', session('user.department_id')))->count() }}</div>
                </div>
                <div class="icon-box"><i class="bi bi-calendar3"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card green">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">حضور اليوم</div>
                    <div class="stat-value mt-2">{{ \App\Models\Attendance::whereDate('recorded_at', today())->count() }}</div>
                </div>
                <div class="icon-box"><i class="bi bi-person-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card orange">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">غيابات اليوم</div>
                    <div class="stat-value mt-2">{{ \App\Models\Attendance::whereDate('recorded_at', today())->where('status', 'absent')->count() }}</div>
                </div>
                <div class="icon-box"><i class="bi bi-person-x"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card purple">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">الطلاب المسجلين</div>
                    <div class="stat-value mt-2">{{ \App\Models\Student::where('department_id', session('user.department_id'))->count() }}</div>
                </div>
                <div class="icon-box"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-funnel me-2"></i>تصفية المحاضرات</span>
    </div>
    <div class="card-body">
        <form id="filter-form" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold">الشعبة</label>
                <select name="section_id" class="form-select">
                    <option value="">كل الشعب</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->name }} — {{ $section->course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">المقرر</label>
                <select name="course_id" class="form-select">
                    <option value="">كل المقررات</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">المحاضر</label>
                <select name="instructor_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($instructors as $instructor)
                        <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">التاريخ</label>
                <input type="date" name="date" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i> بحث
                </button>
            </div>
        </form>
    </div>
</div>

<div id="lectures-results">
    <div class="text-center text-muted py-5"><div class="spinner-border text-primary"></div></div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const $results = $('#lectures-results');
    const searchUrl = @json(route('lectures.search'));

    function load(url) {
        $results.html('<div class="text-center text-muted py-5"><div class="spinner-border text-primary"></div></div>');
        $.get(url, function (html) {
            $results.html(html);
        }).fail(function () {
            $results.html('<div class="alert alert-danger">فشل في تحميل البيانات.</div>');
        });
    }

    function currentUrl() {
        return searchUrl + '?' + $('#filter-form').serialize();
    }

    $('#filter-form').on('submit', function (e) {
        e.preventDefault();
        load(currentUrl());
    });

    $results.on('click', '.pagination a', function (e) {
        e.preventDefault();
        load($(this).attr('href'));
    });

    load(currentUrl());
});
</script>
@endpush
