@extends('layouts.app')

@section('title', 'إضافة امتحان')

@section('content')
<div class="page-header">
    <h1 class="mb-1"><i class="bi bi-clipboard-plus me-2"></i> إضافة امتحان</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('exams.index') }}">الامتحانات</a></li>
            <li class="breadcrumb-item active">إضافة</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('exams.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">العنوان <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">النوع <span class="text-danger">*</span></label>
                    <select name="exam_type" class="form-select @error('exam_type') is-invalid @enderror" required>
                        @foreach(\App\Models\Exam::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(old('exam_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('exam_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">التاريخ <span class="text-danger">*</span></label>
                    <input type="date" name="exam_date" class="form-control @error('exam_date') is-invalid @enderror" value="{{ old('exam_date') }}" required>
                    @error('exam_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">الوقت <span class="text-danger">*</span></label>
                    <input type="time" name="exam_time" class="form-control @error('exam_time') is-invalid @enderror" value="{{ old('exam_time') }}" required>
                    @error('exam_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">المدة (دقيقة) <span class="text-danger">*</span></label>
                    <input type="number" name="duration" min="1" max="600" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', 60) }}" required>
                    @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">الدرجة العظمى <span class="text-danger">*</span></label>
                    <input type="number" name="max_score" min="1" max="1000" class="form-control @error('max_score') is-invalid @enderror" value="{{ old('max_score', 100) }}" required>
                    @error('max_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">المقرر <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">اختر المقرر</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected((string) old('course_id') === (string) $course->id)>{{ $course->title }}</option>
                        @endforeach
                    </select>
                    @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">الشعبة <span class="text-danger">*</span></label>
                    <select name="section_id" class="form-select @error('section_id') is-invalid @enderror" required>
                        <option value="">اختر الشعبة</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" @selected((string) old('section_id') === (string) $section->id)>
                                {{ $section->name }} — {{ $section->course->title ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('section_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> حفظ</button>
                <a href="{{ route('exams.index') }}" class="btn btn-outline-primary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
