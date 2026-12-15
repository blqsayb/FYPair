<?php

namespace App\Http\Requests\Coordinator;

use Illuminate\Foundation\Http\FormRequest;

class MilestoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isCoordinator();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'course_code' => ['required', 'in:CSP600,CSP650'],
            'due_date' => ['required', 'date'],
        ];
    }
}
