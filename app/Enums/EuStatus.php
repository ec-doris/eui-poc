<?php

namespace App\Enums;

enum EuStatus: string
{
    case Member = 'member';
    case Candidate = 'candidate';
    case Efta = 'efta';

    public function label(): string
    {
        return match ($this) {
            self::Member => 'EU member',
            self::Candidate => 'Candidate',
            self::Efta => 'EFTA',
        };
    }
}
