<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const STATUSES = ['present', 'absent', 'late', 'excused'];

    /** Attendance records can only be edited within 24 hours of recording. */
    public const EDIT_WINDOW_HOURS = 24;

    protected $table = 'attendance';

    protected $fillable = ['lecture_id', 'student_id', 'attendance_date', 'status', 'notes', 'recorded_at'];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'recorded_at' => 'datetime',
        ];
    }

    public function lecture(): BelongsTo
    {
        return $this->belongsTo(Lecture::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function isEditable(): bool
    {
        return $this->recorded_at !== null
            && $this->recorded_at->diffInHours(now()) < self::EDIT_WINDOW_HOURS;
    }

    /**
     * Employees may edit within the 24-hour window; the department head (manager) at any time.
     */
    public function canBeEditedBy(User $user): bool
    {
        return $user->isManager() || $this->isEditable();
    }
}
