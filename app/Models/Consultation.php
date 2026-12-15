<?php

namespace App\Models;

use App\Enums\ConsultationMode;
use App\Enums\ConsultationStatus;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'slot_id',
        'project_id',
        'student_id',
        'supervisor_id',
        'agenda',
        'mode',
        'meeting_notes',
        'action_items',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'mode' => ConsultationMode::class,
            'status' => ConsultationStatus::class,
        ];
    }

    public function slot()
    {
        return $this->belongsTo(ConsultationSlot::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
}
