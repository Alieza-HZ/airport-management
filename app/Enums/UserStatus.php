<?php

namespace App\Enums;

enum UserStatus: int
{
    case Pending = 0;
    case Active = 1;
    case Inactive = 2;
    case Banned = 3;

    public function title(): string
    {
        return match ($this) {
            self::Pending => 'در انتظار تایید',
            self::Active => 'فعال',
            self::Inactive => 'غیرفعال',
            self::Banned => 'مسدود',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Active => 'success',
            self::Inactive => 'secondary',
            self::Banned => 'danger',
        };
    }
}
