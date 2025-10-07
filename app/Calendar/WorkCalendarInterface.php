<?php
declare(strict_types=1);

namespace CakeApp\Calendar;

use DateTimeImmutable;

interface WorkCalendarInterface
{
    public function isWorkingDay(DateTimeImmutable $date): bool;
    public function firstWorkingDayOnOrAfter(DateTimeImmutable $date): DateTimeImmutable;
    public function nextWorkingDay(DateTimeImmutable $date): DateTimeImmutable;
}
