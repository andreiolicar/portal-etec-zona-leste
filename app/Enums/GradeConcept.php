<?php

namespace App\Enums;

enum GradeConcept: string
{
    case I = 'I';
    case R = 'R';
    case B = 'B';
    case MB = 'MB';

    public function label(): string
    {
        return match ($this) {
            self::I => 'Insuficiente',
            self::R => 'Regular',
            self::B => 'Bom',
            self::MB => 'Muito Bom',
        };
    }
}
