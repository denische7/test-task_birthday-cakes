<?php
declare(strict_types=1);

namespace CakeApp\Calendar;

use DateTimeImmutable;

final class StandardWorkCalendar implements WorkCalendarInterface
{
    public function __construct(private HolidayPolicyInterface $holidayPolicy) {}

    public function isWorkingDay(DateTimeImmutable $date): bool
    {
        $dow = (int)$date->format('N');
        if ($dow >= 6) {
            return false;
        }
        if ($this->holidayPolicy->isHoliday($date)) {
            return false;
        }
        return true;
    }

    public function firstWorkingDayOnOrAfter(DateTimeImmutable $date): DateTimeImmutable
    {
        $d = $date;
        while (!$this->isWorkingDay($d)) {
            $d = $d->modify('+1 day');
        }
        return $d;
    }

    public function nextWorkingDay(DateTimeImmutable $date): DateTimeImmutable
    {
        $d = $date->modify('+1 day');
        while (!$this->isWorkingDay($d)) {
            $d = $d->modify('+1 day');
        }
        return $d;
    }
}
