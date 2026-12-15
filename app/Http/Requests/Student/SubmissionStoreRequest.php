<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class SubmissionStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isStudent();
    }

    public function rules(): array
    {
        return [
            'milestone_id' => ['required', 'integer'],
            'notes' => ['nullable', 'string', 'max:4000'],
            'file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,zip,ppt,pptx'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.max' => 'The file may not be larger than 10 MB.',
            'file.mimes' => 'Allowed file types: pdf, doc, docx, zip, ppt, pptx.',
        ];
    }
}
