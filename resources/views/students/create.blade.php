@extends('layouts.app')

@section('title', 'إضافة طالب')

@section('content')
<div class="page-header">
    <h1 class="mb-1"><i class="bi bi-person-plus me-2"></i> إضافة طالب</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">الطلاب</a></li>
            <li class="breadcrumb-item active">إضافة</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">الاسم <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">الرقم الجامعي <span class="text-danger">*</span></label>
                    <input type="text" name="student_number" class="form-control @error('student_number') is-invalid @enderror" value="{{ old('student_number') }}" required>
                    @error('student_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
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
                <a href="{{ route('students.index') }}" class="btn btn-outline-primary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
