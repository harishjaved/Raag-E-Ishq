<?php

namespace App\Support;

final class BookingWindow
{
    public static function current(): array
    {
        $now = now('Asia/Kolkata')->toImmutable();
        $opens = $now->setTime(9, 0);
        $closes = $now->setTime(21, 0);
        $open = $now->gte($opens) && $now->lt($closes);
        $nextOpening = $now->lt($opens) ? $opens : $opens->addDay();
        $nextChange = $open ? $closes : $nextOpening;

        return [
            'open' => $open,
            'message' => $open ? '' : 'Booking is restricted. You can book from 9:00 AM IST '
                . ($nextOpening->isSameDay($now) ? 'today.' : 'tomorrow.'),
            'seconds_until_change' => (int) ceil($now->diffInSeconds($nextChange)),
        ];
    }
}
