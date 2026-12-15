<?php

namespace App\Http\Requests;

/**
 * Validates the {date} in the URL exactly like ViewAttendanceDayRequest,
 * but only the department head may delete a whole day.
 */
class DestroyAttendanceDayRequest extends ViewAttendanceDayRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isManager();
    }
}
