<?php

namespace App\Enums;

enum Gender: int
{
    case Male = 1;
    case Female = 2;

    public function title(): string
    {
        return match ($this) {
            self::Male => 'مرد',
            self::Female => 'زن',
        };
    }
}
