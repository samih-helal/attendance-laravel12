<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecture extends Model
{
    protected $fillable = [
        'title',
        'lecture_date',
        'lecture_time',
        'duration',
        'section_id',
        'course_id',
        'instructor_id',
    ];

    protected function casts(): array
    {
        return [
            'lecture_date' => 'date',
            'lecture_time' => 'datetime:H:i',
            'duration' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Department that owns this lecture, resolved through its section.
     */
    public function department()
    {
        return $this->section->department ?? null;
    }

    /**
     * Whether the lecture can still be deleted (no attendance/grades linked).
     */
    public function canBeDeleted(): bool
    {
        return ! $this->attendance()->exists();
    }
}
