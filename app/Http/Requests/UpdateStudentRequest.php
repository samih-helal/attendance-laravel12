<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Only the department head, and only for students of their own department.
     */
    public function authorize(): bool
    {
        return $this->user()?->isManager()
            && $this->route('student')->department_id === $this->session()->get('user.department_id');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'student_number' => [
                'required', 'alpha_num', 'max:20',
                Rule::unique('students', 'student_number')->ignore($this->route('student')),
            ],
            'section_id' => [
                'required', 'integer',
                Rule::exists('sections', 'id')->where('department_id', $this->session()->get('user.department_id')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'student_number.unique' => 'This student number is already registered.',
            'section_id.exists' => 'The selected section does not belong to your department.',
        ];
    }
}
