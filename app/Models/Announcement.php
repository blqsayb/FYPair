<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    public const TARGET_ALL = 'all';

    protected $fillable = [
        'coordinator_id',
        'title',
        'content',
        'target_role',
    ];

    /**
     * target_role is stored as a plain string: 'all' or a Role value
     * (student/supervisor) — 'all' is not an enum case, so no enum cast.
     */
    public function coordinator()
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    public function targets(User $user): bool
    {
        return $this->target_role === self::TARGET_ALL || $this->target_role === $user->role->value;
    }
}
