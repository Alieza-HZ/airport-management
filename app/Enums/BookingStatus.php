<?php

namespace App\Enums;

enum BookingStatus: int
{
    case Pending = 0;
    case Confirmed = 1;
    case Cancelled = 2;

    public function title(): string
    {
        return match ($this) {
            self::Pending => 'در انتظار تایید',
            self::Confirmed => 'قطعی شده',
            self::Cancelled => 'لغو شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Confirmed => 'success',
            self::Cancelled => 'danger',
        };
    }
}
