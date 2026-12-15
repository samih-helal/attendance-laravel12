<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;

/**
 * Same rules as creating a lecture (inherited from StoreLectureRequest),
 * plus: manager only, own department, and the section is locked once
 * attendance exists (those students belong to the original section).
 */
class UpdateLectureRequest extends StoreLectureRequest
{
    public function authorize(): bool
    {
        $lecture = $this->route('lecture')->loadMissing('section');

        return $this->user()?->isManager()
            && $lecture->section?->department_id === $this->session()->get('user.department_id');
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $lecture = $this->route('lecture');

            if ((int) $this->input('section_id') !== $lecture->section_id && $lecture->attendance()->exists()) {
                $validator->errors()->add(
                    'section_id',
                    'The section cannot be changed after attendance has been recorded for this lecture.'
                );
            }
        });
    }
}
