<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployee() || $this->user()?->isManager();
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required', 'string', 'min:3', 'max:200',
                Rule::unique('courses', 'title')->where('department_id', $this->session()->get('user.department_id')),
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
