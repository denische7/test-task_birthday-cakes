<?php
declare(strict_types=1);

namespace CakeApp\Scheduler;

use CakeApp\Calendar\WorkCalendarInterface;
use CakeApp\Domain\CakeDay;
use CakeApp\Domain\Employee;
use CakeApp\Domain\CakeType;
use CakeApp\Scheduler\Rules\CakeFreeFollowingDayRule;
use CakeApp\Scheduler\Rules\TwoDaysInARowRule;

final class CakeScheduler
{
    /** @var list<SchedulingRuleInterface> */
    private array $rules;

    public function __construct(
        private WorkCalendarInterface $calendar
    ) {}

    /**
     * @param iterable<Employee> $employees
     * @return array<string, CakeDay> schedule keyed by Y-m-d
     */
    public function schedule(iterable $employees, int $year): array
    {
        $schedule = $this->initialSchedule($employees, $year);

        $schedule = (new TwoDaysInARowRule())->apply($schedule, $this->calendar);
        $schedule = (new CakeFreeFollowingDayRule())->apply($schedule, $this->calendar);

        uasort($schedule, fn(CakeDay $a, CakeDay $b) => $a->date() <=> $b->date());

        return $schedule;
    }

    /** @param iterable<Employee> $employees */
    private function initialSchedule(iterable $employees, int $year): array
    {
        $result = [];

        foreach ($employees as $e) {
            $birthday = $e->birthdayInYear($year);
            $offDay = $this->calendar->firstWorkingDayOnOrAfter($birthday);
            $cakeDay = $this->calendar->nextWorkingDay($offDay);
            $key = $cakeDay->format('Y-m-d');

            if (!isset($result[$key])) {
                $result[$key] = new CakeDay($cakeDay, [$e->name()], CakeType::Small);
            } else {
                $result[$key]->addName($e->name());
            }
        }

        return $result;
    }
}
