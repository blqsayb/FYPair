<?php

namespace App\Http\Requests\Coordinator;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isCoordinator();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->route('user')->id)],
            'password' => ['nullable', Password::defaults()],
            'staff_or_student_id' => ['nullable', 'string', 'max:40'],
            'program' => ['nullable', 'string', 'max:120'],
            'course_stage' => ['nullable', 'in:CSP600,CSP650'],
            'max_capacity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ];
    }
}
