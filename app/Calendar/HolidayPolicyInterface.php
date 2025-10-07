<?php
declare(strict_types=1);

namespace CakeApp\Calendar;

use DateTimeImmutable;

interface HolidayPolicyInterface
{
    public function isHoliday(DateTimeImmutable $date): bool;
}
