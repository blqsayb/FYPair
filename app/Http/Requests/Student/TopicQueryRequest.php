<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class TopicQueryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isStudent();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:300'],
            'abstract' => ['nullable', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:300'],
        ];
    }
}
