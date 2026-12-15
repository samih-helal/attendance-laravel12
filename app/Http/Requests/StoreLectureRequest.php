<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLectureRequest extends FormRequest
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
            'lecture_date' => ['required', 'date', 'before_or_equal:today'],
            'lecture_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:1'],
            'section_id' => [
                'required', 'integer',
                Rule::exists('sections', 'id')->where('department_id', $departmentId),
            ],
            'course_id' => [
                'required', 'integer',
                Rule::exists('courses', 'id')->where('department_id', $departmentId),
            ],
            'instructor_id' => [
                'required', 'integer',
                Rule::exists('users', 'id')->where('department_id', $departmentId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'lecture_date.before_or_equal' => 'Lecture date cannot be in the future.',
            'duration.min' => 'Duration must be a positive number of minutes.',
        ];
    }
}
