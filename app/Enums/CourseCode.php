<?php

namespace App\Enums;

enum CourseCode: string
{
    case CSP600 = 'CSP600';
    case CSP650 = 'CSP650';

    public function label(): string
    {
        return match ($this) {
            self::CSP600 => 'CSP600 — Project Proposal',
            self::CSP650 => 'CSP650 — Final Project',
        };
    }
}
