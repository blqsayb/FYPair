<?php

namespace App\Models;

use App\Enums\CourseCode;
use App\Enums\ProjectStatus;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'student_id',
        'supervisor_id',
        'title',
        'abstract',
        'keywords',
        'course_code',
        'overall_progress',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'course_code' => CourseCode::class,
            'overall_progress' => 'integer',
            'status' => ProjectStatus::class,
        ];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function submissions()
    {
        return $this->hasMany(ProgressSubmission::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function recomputeProgress(): void
    {
        $milestoneIds = Milestone::where('course_code', $this->course_code->value)->pluck('id');
        $total = $milestoneIds->count();
        $approved = $this->submissions()
            ->whereIn('milestone_id', $milestoneIds)
            ->where('status', 'approved')
            ->count();
        $this->overall_progress = $total > 0 ? (int) round($approved / $total * 100) : 0;
        $this->save();
    }
}
