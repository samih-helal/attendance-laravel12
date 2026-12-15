@extends('layouts.app')

@section('title', 'محاضرة — '.$lecture->title)

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1">{{ $lecture->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('lectures.index') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">تفاصيل المحاضرة</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(session('user.role') === 'manager')
                <a href="{{ route('lectures.edit', $lecture) }}" class="btn btn-light btn-sm">
                    <i class="bi bi-pencil me-2"></i> تعديل المحاضرة
                </a>
                @if($lecture->canBeDeleted())
                <form method="POST" action="{{ route('lectures.destroy', $lecture) }}" class="d-inline"
                      onsubmit="return confirm('هل أنت متأكد من حذف هذه المحاضرة؟ لا يمكن التراجع عن هذا الإجراء.');">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" type="submit">
                        <i class="bi bi-trash me-2"></i> حذف المحاضرة
                    </button>
                </form>
                @else
                {{-- A lecture with attendance can't be deleted; clearing its records first makes it deletable. --}}
                <form method="POST" action="{{ route('lectures.attendance.destroy', $lecture) }}" class="d-inline"
                      onsubmit="return confirm(@js('سيتم حذف '.$lecture->attendance->count().' سجل حضور لهذه المحاضرة. هل أنت متأكد؟'));">
                    @csrf @method('DELETE')
                    <button class="btn btn-warning btn-sm" type="submit">
                        <i class="bi bi-eraser me-2"></i> حذف سجلات الحضور
                    </button>
                </form>
                @endif
            @endif
            <a href="{{ route('lectures.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-right me-2"></i> عودة
            </a>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <span class="text-muted d-block small">التاريخ</span>
                <strong>{{ $lecture->lecture_date->format('Y-m-d') }}</strong>
            </div>
            <div class="col-md-3">
                <span class="text-muted d-block small">الوقت</span>
                <strong>{{ $lecture->lecture_time?->format('H:i') }}</strong>
            </div>
            <div class="col-md-2">
                <span class="text-muted d-block small">المدة</span>
                <strong>{{ $lecture->duration }} دقيقة</strong>
            </div>
            <div class="col-md-2">
                <span class="text-muted d-block small">الشعبة</span>
                <strong>{{ $lecture->section->name ?? '—' }}</strong>
            </div>
            <div class="col-md-2">
                <span class="text-muted d-block small">المقرر</span>
                <strong>{{ $lecture->course->title ?? '—' }}</strong>
            </div>
            <div class="col-md-6">
                <span class="text-muted d-block small">المحاضر</span>
                <strong>{{ $lecture->instructor->name ?? '—' }}</strong>
            </div>
            <div class="col-md-6">
                <span class="text-muted d-block small">تم تسجيل الحضور</span>
                <strong>{{ $lecture->attendance->count() }} / {{ $students->count() }} طالب</strong>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clipboard-check me-2"></i>سجل الحضور — {{ $lecture->section->name ?? 'الشعبة' }}</span>
        @php $lockedCount = $lecture->attendance->where('recorded_at', '<', now()->subHours(24))->count(); @endphp
        @if($lockedCount && session('user.role') !== 'manager')
            <span class="badge bg-warning text-dark">{{ $lockedCount }} سجل مغلق (&gt;24 ساعة)</span>
        @endif
    </div>
    <div class="card-body">
        @if($students->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">لا يوجد طلاب مسجلين في هذه الشعبة.</p>
            </div>
        @else
        <form method="POST" action="{{ route('lectures.attendance.store', $lecture) }}">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>اسم الطالب</th>
                            <th>الرقم الجامعي</th>
                            <th style="width: 160px;">الحالة</th>
                            <th>ملاحظات</th>
                            <th style="width: 160px;">وقت التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                            @php $record = $attendanceByStudent->get($student->id); @endphp
                            @php $locked = $record && ! $record->canBeEditedBy(request()->user()); @endphp
                            <tr class="{{ $locked ? 'table-secondary' : '' }}">
                                <td class="fw-semibold">{{ $student->name }}</td>
                                <td>{{ $student->student_number }}</td>
                                <td>
                                    <input type="hidden" name="attendance[{{ $i }}][student_id]" value="{{ $student->id }}">
                                    <select name="attendance[{{ $i }}][status]" class="form-select form-select-sm"
                                            {{ $locked ? 'disabled' : '' }}>
                                        @foreach(\App\Models\AttendanceStatus::LABELS as $value => $label)
                                            <option value="{{ $value }}" @selected(($record->status ?? 'present') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="attendance[{{ $i }}][notes]" class="form-control form-control-sm"
                                           value="{{ $record->notes ?? '' }}" maxlength="255" {{ $locked ? 'disabled' : '' }}>
                                </td>
                                <td class="small text-muted">
                                    {{ $record?->recorded_at?->format('Y-m-d H:i') ?? '—' }}
                                    @if($locked)<br><span class="badge bg-dark">مغلق</span>@endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @unless($students->every(fn ($s) => ($r = $attendanceByStudent->get($s->id)) && ! $r->canBeEditedBy(request()->user())))
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i> حفظ الحضور
                    </button>
                </div>
            @endunless
        </form>
        @endif
    </div>
</div>
@endsection
