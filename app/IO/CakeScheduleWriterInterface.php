<?php
declare(strict_types=1);

namespace CakeApp\IO;

use CakeApp\Domain\CakeDay;

/** @param iterable<CakeDay> $schedule */
interface CakeScheduleWriterInterface
{
    public function write(iterable $schedule, string $outputPath): void;
}
