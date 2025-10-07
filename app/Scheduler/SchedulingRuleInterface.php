<?php
declare(strict_types=1);

namespace CakeApp\Scheduler;

use CakeApp\Domain\CakeDay;
use CakeApp\Calendar\WorkCalendarInterface;

/**
 * Implementations should be pure and return a new schedule map
 * @param array<string, CakeDay> $schedule keyed by Y-m-d
 * @return array<string, CakeDay>
 */
interface SchedulingRuleInterface
{
    public function apply(array $schedule, WorkCalendarInterface $calendar): array;
}
