<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Pending = 'pending';
    case Reviewed = 'reviewed';
    case NeedsRevision = 'needs_revision';
    case Approved = 'approved';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending review',
            self::Reviewed => 'Reviewed',
            self::NeedsRevision => 'Needs revision',
            self::Approved => 'Approved',
        };
    }
}
