<?php

namespace App\Models;

use App\Enums\CourseCode;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    protected $fillable = [
        'title',
        'description',
        'course_code',
        'due_date',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'course_code' => CourseCode::class,
            'due_date' => 'date',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(ProgressSubmission::class);
    }
}
