<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartAttendanceDayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployee() || $this->user()?->isManager();
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Please choose the day to start.',
            'date.date_format' => 'Please choose a valid date.',
            'date.before_or_equal' => 'You cannot start an attendance day in the future.',
        ];
    }
}
