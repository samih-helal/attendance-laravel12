@extends('layouts.app')

@section('title', 'إضافة محاضرة جديدة')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1">إضافة محاضرة جديدة</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('lectures.index') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">إضافة محاضرة</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('lectures.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold">عنوان المحاضرة <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" minlength="3" maxlength="200" required placeholder="مثال: مقدمة في لارافيل">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">التاريخ <span class="text-danger">*</span></label>
                            <input type="date" name="lecture_date" class="form-control @error('lecture_date') is-invalid @enderror"
                                   value="{{ old('lecture_date', request('lecture_date')) }}" max="{{ now()->toDateString() }}" required>
                            @error('lecture_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الوقت <span class="text-danger">*</span></label>
                            <input type="time" name="lecture_time" class="form-control @error('lecture_time') is-invalid @enderror"
                                   value="{{ old('lecture_time') }}" required>
                            @error('lecture_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المدة (دقيقة) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror"
                                   value="{{ old('duration') }}" min="1" step="1" required placeholder="90">
                            @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الشعبة <span class="text-danger">*</span></label>
                            <select name="section_id" class="form-select @error('section_id') is-invalid @enderror" required>
                                <option value="">اختر الشعبة…</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" @selected(old('section_id') == $section->id)>
                                        {{ $section->name }} — {{ $section->course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('section_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المقرر <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                <option value="">اختر المقرر…</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->title }}</option>
                                @endforeach
                            </select>
                            @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المحاضر <span class="text-danger">*</span></label>
                            <select name="instructor_id" class="form-select @error('instructor_id') is-invalid @enderror" required>
                                <option value="">اختر المحاضر…</option>
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" @selected(old('instructor_id') == $instructor->id)>{{ $instructor->name }}</option>
                                @endforeach
                            </select>
                            @error('instructor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-lg me-2"></i> حفظ المحاضرة
                        </button>
                        <a href="{{ route('lectures.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-2"></i> إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
