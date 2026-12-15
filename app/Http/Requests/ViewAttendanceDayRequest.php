<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ViewAttendanceDayRequest extends FormRequest
{
    /**
     * On failure go to the archive page, not back to the (invalid) previous URL.
     */
    protected $redirectRoute = 'attendance.days.index';

    public function authorize(): bool
    {
        return $this->user()?->isEmployee() || $this->user()?->isManager();
    }

    /**
     * The day page receives the date in the URL (/attendance/days/{date});
     * merge it into the input so it is validated like a normal form field.
     */
    protected function prepareForValidation(): void
    {
        if ($this->route('date') !== null) {
            $this->merge(['date' => $this->route('date')]);
        }
    }

    public function rules(): array
    {
        return [
            'date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.date_format' => 'Please choose a valid date.',
            'date.before_or_equal' => 'You cannot view a future day.',
        ];
    }
}
