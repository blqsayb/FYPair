<?php

namespace App\Models;

use App\Enums\SubmissionStatus;
use Illuminate\Database\Eloquent\Model;

class ProgressSubmission extends Model
{
    protected $fillable = [
        'project_id',
        'milestone_id',
        'student_id',
        'notes',
        'file_path',
        'status',
        'supervisor_feedback',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => SubmissionStatus::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function milestone()
    {
        return $this->belongsTo(Milestone::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
