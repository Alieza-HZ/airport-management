<?php

namespace App\Enums;

enum IsAdmin: int
{
    case False = 0;
    case True = 1;

    public function title(): string
    {
        return match ($this) {
            self::False => 'کاربر عادی',
            self::True => 'مدیر',
        };
    }
}
