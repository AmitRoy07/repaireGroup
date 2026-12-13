<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'Pending';
    case Confirmed = 'Confirmed';
    case InProgress = 'In progress';
    case Completed = 'Completed';
    case Cancelled = 'Cancelled';

    public static function options(): array
    {
        return array_column(self::cases(), 'value', 'value');
    }
}
