<?php

namespace App\Http\Requests\Coordinator;

use Illuminate\Foundation\Http\FormRequest;

class PastFypRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isCoordinator();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:300'],
            'abstract' => ['nullable', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:300'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'supervisor_name' => ['nullable', 'string', 'max:120'],
        ];
    }
}
