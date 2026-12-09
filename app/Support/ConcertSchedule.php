<?php

namespace App\Support;

use Carbon\CarbonImmutable;

final class ConcertSchedule
{
    public static function start(): CarbonImmutable
    {
        return CarbonImmutable::parse('2027-01-17 17:00', 'Asia/Kolkata');
    }

    public static function end(): CarbonImmutable
    {
        return CarbonImmutable::parse('2027-01-17 19:00', 'Asia/Kolkata');
    }

    public static function hours(): string
    {
        $start = self::start();
        $end = self::end();
        $startFormat = $start->format('A') === $end->format('A') ? 'g:i' : 'g:i A';

        return $start->format($startFormat) . '–' . $end->format('g:i A') . ' IST';
    }
}
