{{-- "Start new day" form (AttendanceDayController@start, validated by StartAttendanceDayRequest). --}}
<form method="POST" action="{{ route('attendance.days.start') }}" class="d-flex align-items-center gap-2">
    @csrf
    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" style="width: 170px;"
           value="{{ old('date', $defaultDate ?? now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
    <button type="submit" class="btn btn-success fw-semibold text-nowrap">
        <i class="bi bi-calendar-plus me-1"></i> بدء يوم جديد
    </button>
</form>
