@extends('layouts.app')

@section('title', 'الأيام السابقة')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1"><i class="bi bi-clock-history me-2"></i> الأيام السابقة</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('lectures.index') }}">الحضور</a></li>
                    <li class="breadcrumb-item active">الأيام السابقة</li>
                </ol>
            </nav>
        </div>
        @include('attendance_days._start_form')
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('attendance.days.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">اختر يوماً لاستعراضه</label>
                <input type="date" name="date" class="form-control" max="{{ now()->toDateString() }}" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> عرض اليوم
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-bold">سجل أيام الحضور</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>اليوم</th>
                    <th>المحاضرات</th>
                    <th>سجلات الحضور</th>
                    <th>الغياب</th>
                    <th>بدأه</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($days as $day)
                    @php
                        $key = $day->attendance_date->toDateString();
                        $stats = $attendanceStats[$key] ?? null;
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $key }}</td>
                        <td>{{ $day->attendance_date->locale('ar')->dayName }}</td>
                        <td>{{ $lectureCounts[$key] ?? 0 }}</td>
                        <td>{{ $stats->recorded ?? 0 }}</td>
                        <td><span class="badge-absent">{{ $stats->absences ?? 0 }}</span></td>
                        <td>{{ $day->starter->name ?? '—' }}</td>
                        <td>
                            <a href="{{ route('attendance.days.show', $key) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> عرض
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">لا توجد أيام مسجلة بعد. ابدأ يوماً جديداً.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $days->links() }}</div>
@endsection
