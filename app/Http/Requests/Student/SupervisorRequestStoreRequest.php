<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupervisorRequestStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isStudent();
    }

    public function rules(): array
    {
        return [
            'supervisor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'supervisor'),
            ],
            'proposed_title' => ['required', 'string', 'max:300'],
            'proposed_abstract' => ['nullable', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:300'],
            'similarity_score' => ['nullable', 'numeric', 'between:0,100'],
        ];
    }

    public function messages(): array
    {
        return [
            'supervisor_id.exists' => 'The selected supervisor could not be found.',
        ];
    }
}
