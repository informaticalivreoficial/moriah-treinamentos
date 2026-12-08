<?php

namespace App\Support;

use DateTimeInterface;
use Google\Analytics\Data\V1beta\MinuteRange;
use Spatie\Analytics\Period;

/**
 * Contorna o bug do Period::toMinuteRange() do spatie/laravel-analytics,
 * que usa o minuto atual como "minutos atrás" e faz a API rejeitar a consulta
 * quando o minuto atual é maior que o intervalo solicitado.
 */
class RealtimePeriod extends Period
{
    public function __construct(
        DateTimeInterface $startDate,
        DateTimeInterface $endDate,
        private readonly int $minutesAgo = 20,
    ) {
        parent::__construct($startDate, $endDate);
    }

    public static function lastMinutes(int $minutes = 20): self
    {
        return new self(now()->subMinutes($minutes), now(), $minutes);
    }

    public function toMinuteRange(): MinuteRange
    {
        return (new MinuteRange)
            ->setStartMinutesAgo($this->minutesAgo)
            ->setEndMinutesAgo(0);
    }
}
