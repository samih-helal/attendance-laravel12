@extends('layouts.app')

@section('title', 'حضور يوم ' . $date->toDateString())

@section('content')
@php
    $absentCount = $records->where('status', 'absent')->count();
    $lateCount = $records->where('status', 'late')->count();
    $isManager = session('user.role') === 'manager';
@endphp

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1">
                <i class="bi bi-calendar-day me-2"></i> حضور يوم {{ $date->toDateString() }}
                <small class="fs-6 opacity-75">({{ $date->locale('ar')->dayName }})</small>
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('lectures.index') }}">الحضور</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('attendance.days.index') }}">الأيام السابقة</a></li>
                    <li class="breadcrumb-item active">{{ $date->toDateString() }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if($previousDay)
                <a href="{{ route('attendance.days.show', $previousDay->attendance_date->toDateString()) }}" class="btn btn-outline-light">
                    <i class="bi bi-chevron-right"></i> اليوم السابق
                </a>
            @endif
            @if($nextDay)
                <a href="{{ route('attendance.days.show', $nextDay->attendance_date->toDateString()) }}" class="btn btn-outline-light">
                    اليوم التالي <i class="bi bi-chevron-left"></i>
                </a>
            @endif
            @if($isManager && ($day || $lectures->isNotEmpty()))
                {{-- AttendanceDayController@destroy: deletes records, then lectures, then the day --}}
                <form method="POST" action="{{ route('attendance.days.destroy', $date->toDateString()) }}" class="d-inline"
                      onsubmit="return confirm(@js('حذف يوم '.$date->toDateString().' بالكامل سيحذف '.$lectures->count().' محاضرة و'.$records->count().' سجل حضور. لا يمكن التراجع. هل أنت متأكد؟'));">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> حذف اليوم</button>
                </form>
            @endif
        </div>
    </div>
</div>

@if($day)
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-1"></i>
        تم بدء هذا اليوم{{ $day->starter ? ' بواسطة ' . $day->starter->name : '' }} في {{ $day->created_at->format('Y-m-d H:i') }}.
    </div>
@else
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-exclamation-triangle me-1"></i> لم يتم بدء هذا اليوم بعد.</span>
        @include('attendance_days._start_form', ['defaultDate' => $date->toDateString()])
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="text-muted small">المحاضرات</div>
            <div class="fs-3 fw-bold">{{ $lectures->count() }}</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="text-muted small">سجلات الحضور</div>
            <div class="fs-3 fw-bold">{{ $records->count() }}</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="text-muted small">الغياب</div>
            <div class="fs-3 fw-bold text-danger">{{ $absentCount }}</div>
        </div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-center"><div class="card-body">
            <div class="text-muted small">التأخير</div>
            <div class="fs-3 fw-bold text-warning">{{ $lateCount }}</div>
        </div></div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">محاضرات اليوم</span>
        <a href="{{ route('lectures.create', ['lecture_date' => $date->toDateString()]) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg"></i> إضافة محاضرة لهذا اليوم
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>المحاضرة</th>
                    <th>الوقت</th>
                    <th>المقرر</th>
                    <th>الشعبة</th>
                    <th>المحاضر</th>
                    <th>الحضور المسجل</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($lectures as $lecture)
                    <tr>
                        <td class="fw-semibold">{{ $lecture->title }}</td>
                        <td>{{ $lecture->lecture_time?->format('H:i') }}</td>
                        <td>{{ $lecture->course->title ?? '—' }}</td>
                        <td>{{ $lecture->section->name ?? '—' }}</td>
                        <td>{{ $lecture->instructor->name ?? '—' }}</td>
                        <td>{{ $lecture->attendance_count }} / {{ $enrolledBySection[$lecture->section_id] ?? 0 }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('lectures.show', $lecture) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> تسجيل / مراجعة الحضور
                            </a>
                            @if($isManager)
                                <a href="{{ route('lectures.edit', $lecture) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">لا توجد محاضرات في هذا اليوم.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold">سجلات حضور اليوم</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>الرقم الجامعي</th>
                    <th>المحاضرة</th>
                    <th>الحالة</th>
                    <th>ملاحظات</th>
                    <th>وقت التسجيل</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                    <tr>
                        <td>{{ $record->student->name ?? '—' }}</td>
                        <td>{{ $record->student->student_number ?? '—' }}</td>
                        <td>{{ $record->lecture->title ?? '—' }}</td>
                        <td><span class="badge-{{ $record->status }}">{{ \App\Models\AttendanceStatus::label($record->status) }}</span></td>
                        <td>{{ $record->notes ?? '—' }}</td>
                        <td>{{ $record->recorded_at?->format('Y-m-d H:i') }}</td>
                        <td class="text-nowrap">
                            @if($record->canBeEditedBy(request()->user()))
                                <a href="{{ route('attendance.edit', $record) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                            @endif
                            @if($isManager)
                                <form method="POST" action="{{ route('attendance.destroy', $record) }}" class="d-inline"
                                      onsubmit="return confirm(@js('حذف سجل حضور الطالب «'.($record->student->name ?? '').'» لهذه المحاضرة؟'));">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> حذف</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">لا توجد سجلات حضور لهذا اليوم بعد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
