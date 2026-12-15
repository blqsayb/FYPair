<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    public const TYPE_REQUEST_SUBMITTED = 'request_submitted';
    public const TYPE_REQUEST_APPROVED = 'request_approved';
    public const TYPE_REQUEST_REJECTED = 'request_rejected';
    public const TYPE_CONSULTATION_BOOKED = 'consultation_booked';
    public const TYPE_CONSULTATION_UPDATED = 'consultation_updated';
    public const TYPE_SUBMISSION_SUBMITTED = 'submission_submitted';
    public const TYPE_SUBMISSION_FEEDBACK = 'submission_feedback';
    public const TYPE_DEADLINE_REMINDER = 'deadline_reminder';
    public const TYPE_ANNOUNCEMENT = 'announcement';
    public const TYPE_MESSAGE = 'message';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'is_read',
        'sent_via_email',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'sent_via_email' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
