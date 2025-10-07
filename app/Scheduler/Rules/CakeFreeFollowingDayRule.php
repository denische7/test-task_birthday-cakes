<?php
declare(strict_types=1);

namespace CakeApp\Scheduler\Rules;

use CakeApp\Domain\CakeDay;
use CakeApp\Scheduler\SchedulingRuleInterface;
use CakeApp\Calendar\WorkCalendarInterface;

/**
 * For health reasons, the day after each cake must be cake-free.
 * Any cakes due on a cake-free day are postponed to the next working day.
 * There is never more than one cake a day.
 */
final class CakeFreeFollowingDayRule implements SchedulingRuleInterface
{
    public function apply(array $schedule, WorkCalendarInterface $calendar): array
    {
        if (count($schedule) <= 1) return $schedule;

        uasort($schedule, fn(CakeDay $a, CakeDay $b) => $a->date() <=> $b->date());

        $originalKeys = array_keys($schedule);

        foreach ($originalKeys as $key) {
            if (!isset($schedule[$key])) continue;
            $day = $schedule[$key];

            $cakeFree   = $calendar->nextWorkingDay($day->date());
            $cakeFreeKey = $cakeFree->format('Y-m-d');

            if (isset($schedule[$cakeFreeKey])) {
                $moving = $schedule[$cakeFreeKey];
                unset($schedule[$cakeFreeKey]);

                $post = $calendar->nextWorkingDay($cakeFree);
                while (isset($schedule[$post->format('Y-m-d')])) {
                    $post = $calendar->nextWorkingDay($post);
                }

                $schedule[$post->format('Y-m-d')] = new CakeDay(
                    $post,
                    $moving->names(),
                    $moving->type()
                );
            }
        }

        uasort($schedule, fn(CakeDay $a, CakeDay $b) => $a->date() <=> $b->date());
        return $schedule;
    }
}
