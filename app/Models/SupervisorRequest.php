<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Model;

class SupervisorRequest extends Model
{
    protected $fillable = [
        'student_id',
        'supervisor_id',
        'proposed_title',
        'proposed_abstract',
        'keywords',
        'similarity_score',
        'status',
        'remarks',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'similarity_score' => 'float',
            'status' => RequestStatus::class,
            'responded_at' => 'datetime',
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
}
