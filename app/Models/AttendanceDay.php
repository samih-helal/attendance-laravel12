<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceDay extends Model
{
    protected $fillable = ['department_id', 'attendance_date', 'started_by'];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function starter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'started_by');
    }

    /**
     * Return the department's attendance day for the date, creating it if it doesn't exist.
     * Existing days are never modified, so past days are not overwritten.
     */
    public static function firstOrStart(int $departmentId, string $date, ?int $userId = null): self
    {
        return static::where('department_id', $departmentId)->whereDate('attendance_date', $date)->first()
            ?? static::create([
                'department_id' => $departmentId,
                'attendance_date' => $date,
                'started_by' => $userId,
            ]);
    }
}
