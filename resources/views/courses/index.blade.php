@extends('layouts.app')

@section('title', 'المقررات')

@section('content')
@php $isManager = session('user.role') === 'manager'; @endphp
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1"><i class="bi bi-book me-2"></i> المقررات</h1>
            <p class="mb-0 opacity-75">مقررات القسم وشعبها</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-light text-primary fw-semibold">
            <i class="bi bi-plus-lg me-2"></i> إضافة مقرر
        </a>
    </div>
</div>

@forelse($courses as $course)
    <div class="card mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">{{ $course->title }}</span>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">{{ $course->sections_count }} شعبة · {{ $course->students_count }} طالب · {{ $course->lectures_count }} محاضرة</span>
                @if($isManager)
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i> تعديل
                    </a>
                    {{-- Deleting is refused while students are enrolled (see CourseController@destroy) --}}
                    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="d-inline"
                          onsubmit="return confirm(@js('حذف المقرر «'.$course->title.'» سيحذف معه '.$course->sections_count.' شعبة و'.$course->lectures_count.' محاضرة وسجلات حضورها وامتحاناته. هل أنت متأكد؟'));">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> حذف</button>
                    </form>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if($course->sections->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($course->sections as $section)
                        <span class="badge bg-light text-dark border p-2">
                            {{ $section->name }} <span class="text-muted">({{ $section->students_count }} طالب)</span>
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-muted small">لا توجد شعب لهذا المقرر بعد.</p>
            @endif

            {{-- Add section (CourseController@storeSection, validated by StoreSectionRequest) --}}
            <form method="POST" action="{{ route('courses.sections.store', $course) }}" class="d-flex gap-2" style="max-width: 420px;">
                @csrf
                <input type="text" name="name" class="form-control form-control-sm" placeholder="اسم الشعبة الجديدة" required maxlength="100">
                <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">
                    <i class="bi bi-plus"></i> إضافة شعبة
                </button>
            </form>
        </div>
    </div>
@empty
    <div class="card"><div class="card-body text-center text-muted py-4">لا توجد مقررات بعد.</div></div>
@endforelse
@endsection
