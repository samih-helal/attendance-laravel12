<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exam extends Model
{
    public const TYPES = [
        'quiz' => 'اختبار قصير',
        'midterm' => 'امتحان نصفي',
        'final' => 'امتحان نهائي',
    ];

    protected $fillable = [
        'title',
        'exam_type',
        'exam_date',
        'exam_time',
        'duration',
        'max_score',
        'course_id',
        'section_id',
    ];

    protected function casts(): array
    {
        return [
            'exam_date' => 'date',
            'duration' => 'integer',
            'max_score' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
