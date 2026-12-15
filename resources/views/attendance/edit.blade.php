@extends('layouts.app')

@section('title', 'تعديل سجل حضور')

@section('content')
@php $date = $attendance->lecture->lecture_date->toDateString(); @endphp
<div class="page-header">
    <h1 class="mb-1"><i class="bi bi-pencil-square me-2"></i> تعديل سجل حضور</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('attendance.days.index') }}">الأيام السابقة</a></li>
            <li class="breadcrumb-item"><a href="{{ route('attendance.days.show', $date) }}">{{ $date }}</a></li>
            <li class="breadcrumb-item active">تعديل سجل</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-4"><span class="text-muted d-block small">الطالب</span><strong>{{ $attendance->student->name ?? '—' }}</strong></div>
            <div class="col-md-4"><span class="text-muted d-block small">المحاضرة</span><strong>{{ $attendance->lecture->title }}</strong></div>
            <div class="col-md-4"><span class="text-muted d-block small">المقرر / الشعبة</span><strong>{{ $attendance->lecture->course->title ?? '—' }} / {{ $attendance->lecture->section->name ?? '—' }}</strong></div>
        </div>

        {{-- PATCH attendance/{id} -> AttendanceController@update, validated by UpdateAttendanceRequest --}}
        <form method="POST" action="{{ route('attendance.update', $attendance) }}">
            @csrf @method('PATCH')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">الحالة <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach(\App\Models\AttendanceStatus::LABELS as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $attendance->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">ملاحظات</label>
                    <input type="text" name="notes" maxlength="255" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes', $attendance->notes) }}">
                    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> حفظ التعديلات</button>
                <a href="{{ route('attendance.days.show', $date) }}" class="btn btn-outline-primary">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
