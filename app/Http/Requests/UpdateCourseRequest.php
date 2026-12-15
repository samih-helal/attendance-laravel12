<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Only the department head, and only for courses of their own department.
     */
    public function authorize(): bool
    {
        return $this->user()?->isManager()
            && $this->route('course')->department_id === $this->session()->get('user.department_id');
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required', 'string', 'min:3', 'max:200',
                Rule::unique('courses', 'title')
                    ->where('department_id', $this->session()->get('user.department_id'))
                    ->ignore($this->route('course')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.unique' => 'A course with this title already exists in your department.',
        ];
    }
}
