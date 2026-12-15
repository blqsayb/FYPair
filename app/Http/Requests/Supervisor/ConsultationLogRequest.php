<?php

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class ConsultationLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isSupervisor();
    }

    public function rules(): array
    {
        return [
            'agenda' => ['nullable', 'string', 'max:500'],
            'meeting_notes' => ['nullable', 'string', 'max:4000'],
            'action_items' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:scheduled,completed,cancelled'],
        ];
    }
}
