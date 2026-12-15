@extends('layouts.app')

@section('title', 'الطلاب')

@section('content')
@php $isManager = session('user.role') === 'manager'; @endphp
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="mb-1"><i class="bi bi-person me-2"></i> الطلاب</h1>
            <p class="mb-0 opacity-75">طلاب القسم</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-light text-primary fw-semibold">
            <i class="bi bi-plus-lg me-2"></i> إضافة طالب
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold">بحث</label>
                <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="الاسم أو الرقم الجامعي">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">الشعبة</label>
                <select name="section_id" class="form-select">
                    <option value="">كل الشعب</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" @selected((string) request('section_id') === (string) $section->id)>
                            {{ $section->name }} — {{ $section->course->title ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i> تصفية</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>الرقم الجامعي</th>
                    <th>الشعبة</th>
                    <th>المقرر</th>
                    <th>سجلات الحضور</th>
                    @if($isManager)<th></th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td class="fw-semibold">{{ $student->name }}</td>
                        <td>{{ $student->student_number }}</td>
                        <td>{{ $student->section->name ?? '—' }}</td>
                        <td>{{ $student->section->course->title ?? '—' }}</td>
                        <td>{{ $student->attendance_count }}</td>
                        @if($isManager)
                            <td class="text-nowrap">
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline"
                                      onsubmit="return confirm(@js('حذف الطالب «'.$student->name.'» سيحذف معه '.$student->attendance_count.' سجل حضور. هل أنت متأكد؟'));">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> حذف</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $isManager ? 6 : 5 }}" class="text-center text-muted py-4">لا يوجد طلاب.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $students->links() }}</div>
@endsection
