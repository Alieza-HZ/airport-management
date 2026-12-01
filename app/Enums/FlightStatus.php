<?php

namespace App\Enums;

enum FlightStatus: int
{
    case Scheduled = 0;
    case Delayed = 1;
    case Cancelled = 2;
    case Completed = 3;

    public function title(): string
    {
        return match ($this) {
            self::Scheduled => 'برنامه‌ریزی شده',
            self::Delayed => 'تاخیر دار',
            self::Cancelled => 'لغو شده',
            self::Completed => 'انجام شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Scheduled => 'primary',
            self::Delayed => 'warning',
            self::Cancelled => 'danger',
            self::Completed => 'success',
        };
    }
}
