<?php

namespace App\Http\Requests\Coordinator;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isCoordinator();
    }

    public function rules(): array
    {
        return [
            'supervisor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'supervisor'),
            ],
            'title' => ['nullable', 'string', 'max:300'],
        ];
    }
}
