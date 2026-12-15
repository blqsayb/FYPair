<?php

namespace App\Http\Requests\Coordinator;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isCoordinator();
    }

    public function rules(): array
    {
        $role = $this->input('role');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', Password::defaults()],
            'role' => ['required', 'in:student,supervisor,coordinator'],
            'staff_or_student_id' => ['required', 'string', 'max:40'],
            'program' => ['nullable', 'string', 'max:120'],
            'course_stage' => ['nullable', 'required_if:role,student', 'in:CSP600,CSP650'],
            'expertise_areas' => ['nullable', 'required_if:role,supervisor', 'string', 'max:1000'],
            'research_interests' => ['nullable', 'string', 'max:2000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'max_capacity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ];
    }
}
