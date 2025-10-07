<?php
declare(strict_types=1);

namespace CakeApp\Calendar;

use DateTimeImmutable;

final class FixedHolidayPolicy implements HolidayPolicyInterface
{
    /** @param list<string> $mdHolidays e.g. ['01-01','12-25','12-26'] */
    public function __construct(private array $mdHolidays = ['01-01','12-25','12-26']) {}

    public function isHoliday(DateTimeImmutable $date): bool
    {
        return in_array($date->format('m-d'), $this->mdHolidays, true);
    }
}
