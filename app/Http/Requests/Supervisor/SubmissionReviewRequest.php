<?php

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class SubmissionReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isSupervisor();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:approved,needs_revision,reviewed'],
            'feedback' => ['nullable', 'string', 'max:4000'],
        ];
    }
}
