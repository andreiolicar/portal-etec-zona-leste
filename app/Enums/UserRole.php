<?php

namespace App\Enums;

enum UserRole: string
{
    case Professor = 'professor';
    case Aluno = 'aluno';

    public function label(): string
    {
        return match ($this) {
            self::Professor => 'Professor',
            self::Aluno => 'Aluno',
        };
    }
}
