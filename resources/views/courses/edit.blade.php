@extends('layouts.app')

@section('title', 'تعديل مقرر')

@section('content')
<div class="page-header">
    <h1 class="mb-1"><i class="bi bi-pencil-square me-2"></i> تعديل المقرر</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">المقررات</a></li>
            <li class="breadcrumb-item active">{{ $course->title }}</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf @method('PUT')
            <div class="col-md-6">
                <label class="form-label fw-semibold">اسم المقرر <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $course->title) }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> حفظ التعديلات</button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
