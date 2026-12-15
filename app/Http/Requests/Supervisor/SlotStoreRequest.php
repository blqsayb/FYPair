<?php

namespace App\Http\Requests\Supervisor;

use Illuminate\Foundation\Http\FormRequest;

class SlotStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) auth()->user()?->isSupervisor();
    }

    public function rules(): array
    {
        return [
            'recurrence' => ['required', 'in:weekly,adhoc'],
            'day_of_week' => ['nullable', 'required_if:recurrence,weekly', 'integer', 'between:0,6'],
            'slot_date' => ['nullable', 'required_if:recurrence,adhoc', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'mode' => ['required', 'in:f2f,online'],
        ];
    }
}
