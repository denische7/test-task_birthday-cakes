#!/usr/bin/env php
<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use CakeApp\IO\TextFileEmployeeListReader;
use CakeApp\IO\CsvCakeScheduleWriter;
use CakeApp\Calendar\FixedHolidayPolicy;
use CakeApp\Calendar\StandardWorkCalendar;
use CakeApp\Scheduler\CakeScheduler;

if ($argc < 3 || $argc > 4) {
    fwrite(STDERR, "Usage: php bin/cake_days.php <employees.txt> <output.csv> [year]\n");
    exit(1);
}

$input = $argv[1];
$output = $argv[2];
$year = $argc === 4 ? (int)$argv[3] : (int)date('Y');

$reader = new TextFileEmployeeListReader($input);
$writer = new CsvCakeScheduleWriter();
$calendar = new StandardWorkCalendar(new FixedHolidayPolicy());

$scheduler = new CakeScheduler($calendar);

$schedule = $scheduler->schedule($reader, $year);
$writer->write($schedule, $output);

echo "Cake days generated in: {$output}\n";
