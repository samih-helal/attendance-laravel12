<?php

namespace App\Http\Requests;

use App\Models\Attendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RecordAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployee() || $this->user()?->isManager();
    }

    public function rules(): array
    {
        return [
            'attendance' => ['required', 'array', 'min:1'],
            'attendance.*.student_id' => ['required', 'integer', 'distinct'],
            'attendance.*.status' => ['required', Rule::in(Attendance::STATUSES)],
            'attendance.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $lecture = $this->route('lecture');

            if (! $lecture) {
                return;
            }

            $enrolledIds = $lecture->section->students()->pluck('students.id')->all();

            foreach ((array) $this->input('attendance', []) as $i => $row) {
                $studentId = $row['student_id'] ?? null;

                if ($studentId && ! in_array((int) $studentId, array_map('intval', $enrolledIds), true)) {
                    $validator->errors()->add(
                        "attendance.$i.student_id",
                        'The selected student is not enrolled in this section.'
                    );
                }
            }
        });
    }
}
