<?php

namespace App\Enums;

enum ConsultationMode: string
{
    case FaceToFace = 'f2f';
    case Online = 'online';

    public function label(): string
    {
        return match ($this) {
            self::FaceToFace => 'Face-to-face',
            self::Online => 'Online',
        };
    }
}
