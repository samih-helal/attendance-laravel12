<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployee() || $this->user()?->isManager();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'student_number' => ['required', 'alpha_num', 'max:20', 'unique:students,student_number'],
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
