@extends('layouts.app')

@section('title', 'تعديل المحاضرة')

@section('content')
@php $hasAttendance = $lecture->attendance()->exists(); @endphp
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1">تعديل المحاضرة</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('lectures.index') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('lectures.show', $lecture) }}">{{ $lecture->title }}</a></li>
                    <li class="breadcrumb-item active">تعديل</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('lectures.update', $lecture) }}">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-semibold">عنوان المحاضرة <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $lecture->title) }}" minlength="3" maxlength="200" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">التاريخ <span class="text-danger">*</span></label>
                            <input type="date" name="lecture_date" class="form-control @error('lecture_date') is-invalid @enderror"
                                   value="{{ old('lecture_date', $lecture->lecture_date->toDateString()) }}" max="{{ now()->toDateString() }}" required>
                            @error('lecture_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($hasAttendance)<div class="form-text">تغيير التاريخ ينقل سجلات حضور المحاضرة إلى اليوم الجديد.</div>@endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الوقت <span class="text-danger">*</span></label>
                            <input type="time" name="lecture_time" class="form-control @error('lecture_time') is-invalid @enderror"
                                   value="{{ old('lecture_time', $lecture->lecture_time?->format('H:i')) }}" required>
                            @error('lecture_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المدة (دقيقة) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror"
                                   value="{{ old('duration', $lecture->duration) }}" min="1" step="1" required>
                            @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الشعبة <span class="text-danger">*</span></label>
                            <select name="section_id" class="form-select @error('section_id') is-invalid @enderror" required>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" @selected(old('section_id', $lecture->section_id) == $section->id)>
                                        {{ $section->name }} — {{ $section->course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('section_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($hasAttendance)<div class="form-text">لا يمكن تغيير الشعبة بعد تسجيل الحضور.</div>@endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المقرر <span class="text-danger">*</span></label>
                            <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" @selected(old('course_id', $lecture->course_id) == $course->id)>{{ $course->title }}</option>
                                @endforeach
                            </select>
                            @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المحاضر <span class="text-danger">*</span></label>
                            <select name="instructor_id" class="form-select @error('instructor_id') is-invalid @enderror" required>
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" @selected(old('instructor_id', $lecture->instructor_id) == $instructor->id)>{{ $instructor->name }}</option>
                                @endforeach
                            </select>
                            @error('instructor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-lg me-2"></i> حفظ التعديلات
                        </button>
                        <a href="{{ route('lectures.show', $lecture) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-2"></i> إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
