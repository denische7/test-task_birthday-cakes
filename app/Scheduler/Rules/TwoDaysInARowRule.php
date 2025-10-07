<?php
declare(strict_types=1);

namespace CakeApp\Scheduler\Rules;

use CakeApp\Domain\CakeDay;
use CakeApp\Domain\CakeType;
use CakeApp\Scheduler\SchedulingRuleInterface;
use CakeApp\Calendar\WorkCalendarInterface;

/**
 * If there is to be cake two working days in a row,
 * we instead provide one large cake on the second day (merge previous into second).
 */
final class TwoDaysInARowRule implements SchedulingRuleInterface
{
    public function apply(array $schedule, WorkCalendarInterface $calendar): array
    {
        if (count($schedule) <= 1) return $schedule;

        uasort($schedule, fn(CakeDay $a, CakeDay $b) => $a->date() <=> $b->date());

        /** @var CakeDay[] $days */
        $days = array_values($schedule);
        $result = [];
        $i = 0; $n = count($days);

        while ($i < $n) {
            $cur = $days[$i];

            if ($i + 1 < $n) {
                $next = $days[$i + 1];

                if ($calendar->nextWorkingDay($cur->date())->format('Y-m-d') === $next->date()->format('Y-m-d')) {
                    $merged = new CakeDay(
                        $next->date(),
                        array_merge($next->names(), $cur->names()),
                        CakeType::Large
                    );
                    $result[$merged->date()->format('Y-m-d')] = $merged;

                    $i += 2;
                    continue;
                }
            }

            $result[$cur->date()->format('Y-m-d')] = $cur;
            $i++;
        }

        return $result;
    }
}
