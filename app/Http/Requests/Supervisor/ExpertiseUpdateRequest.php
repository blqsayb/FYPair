<?php

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class ExpertiseUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isSupervisor();
    }

    public function rules(): array
    {
        return [
            'expertise_areas' => ['required', 'string', 'max:1000'],
            'research_interests' => ['nullable', 'string', 'max:2000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }
}
