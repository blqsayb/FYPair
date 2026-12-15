<?php

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class RequestDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isSupervisor();
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:approve,reject'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
