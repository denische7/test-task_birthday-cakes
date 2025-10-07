<?php
declare(strict_types=1);

namespace CakeApp\IO;

use CakeApp\Domain\CakeDay;

final class CsvCakeScheduleWriter implements CakeScheduleWriterInterface
{
    public function write(iterable $schedule, string $outputPath): void
    {
        $fh = fopen($outputPath, 'w');
        if (!$fh) {
            throw new \RuntimeException("Cannot write to: {$outputPath}");
        }
        fputcsv($fh, ['Date', 'Number of Small Cakes', 'Number of Large Cakes', 'Names of people getting cake']);
        foreach ($schedule as $cakeDay) {
            $small = $cakeDay->type()->value === 'small' ? count($cakeDay->names()) : 0;
            $large = $cakeDay->type()->value === 'large' ? 1 : 0;
            fputcsv($fh, [
                $cakeDay->date()->format('Y-m-d'),
                $small,
                $large,
                implode(', ', $cakeDay->names())
            ]);
        }
        fclose($fh);
    }
}
