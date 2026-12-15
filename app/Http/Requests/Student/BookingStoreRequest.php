<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class BookingStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isStudent();
    }

    public function rules(): array
    {
        return [
            'slot_id' => ['required', 'integer'],
            'mode' => ['required', 'in:f2f,online'],
            'agenda' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'mode.required' => 'Choose a meeting mode (face-to-face or online).',
        ];
    }
}
