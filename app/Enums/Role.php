<?php

namespace App\Enums;

enum Role: string
{
    case Student = 'student';
    case Supervisor = 'supervisor';
    case Coordinator = 'coordinator';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Student',
            self::Supervisor => 'Supervisor',
            self::Coordinator => 'FYP Coordinator',
        };
    }
}
