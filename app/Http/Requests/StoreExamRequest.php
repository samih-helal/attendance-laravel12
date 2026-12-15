<?php

namespace App\Http\Requests;

use App\Models\Exam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployee() || $this->user()?->isManager();
    }

    public function rules(): array
    {
        $departmentId = $this->session()->get('user.department_id');

        return [
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'exam_type' => ['required', Rule::in(array_keys(Exam::TYPES))],
            'exam_date' => ['required', 'date_format:Y-m-d'],
            'exam_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:1', 'max:600'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'course_id' => [
                'required', 'integer',
                Rule::exists('courses', 'id')->where('department_id', $departmentId),
            ],
            'section_id' => [
                'required', 'integer',
                Rule::exists('sections', 'id')
                    ->where('department_id', $departmentId)
                    ->where('course_id', (int) $this->input('course_id')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'section_id.exists' => 'The selected section does not belong to the selected course.',
            'duration.min' => 'Duration must be a positive number of minutes.',
        ];
    }
}
