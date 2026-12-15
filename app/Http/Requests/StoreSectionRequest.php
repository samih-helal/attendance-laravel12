<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSectionRequest extends FormRequest
{
    /**
     * Staff can only add sections to courses of their own department.
     */
    public function authorize(): bool
    {
        $isStaff = $this->user()?->isEmployee() || $this->user()?->isManager();

        return $isStaff && $this->route('course')->department_id === $this->session()->get('user.department_id');
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('sections', 'name')->where('course_id', $this->route('course')->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the section name.',
            'name.unique' => 'This course already has a section with this name.',
        ];
    }
}
