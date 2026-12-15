<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2"></i>نتائج المحاضرات</span>
        <span class="badge bg-light text-dark">{{ $lectures->total() }} محاضرة</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>عنوان المحاضرة</th>
                    <th>التاريخ</th>
                    <th>الوقت</th>
                    <th>المدة</th>
                    <th>الشعبة</th>
                    <th>المقرر</th>
                    <th>المحاضر</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($lectures as $lecture)
                <tr>
                    <td class="fw-semibold">{{ $lecture->title }}</td>
                    <td>{{ $lecture->lecture_date->format('Y-m-d') }}</td>
                    <td>{{ $lecture->lecture_time?->format('H:i') }}</td>
                    <td>{{ $lecture->duration }} دقيقة</td>
                    <td>{{ $lecture->section->name ?? '—' }}</td>
                    <td>{{ $lecture->course->title ?? $lecture->section->course->title ?? '—' }}</td>
                    <td>{{ $lecture->instructor->name ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('lectures.show', $lecture) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> عرض
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">لا توجد محاضرات مطابقة.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($lectures->hasPages())
<div class="mt-3">{{ $lectures->links() }}</div>
@endif
