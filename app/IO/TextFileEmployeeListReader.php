<?php
declare(strict_types=1);

namespace CakeApp\IO;

use CakeApp\Domain\Employee;
use DateTimeImmutable;
use RuntimeException;

final class TextFileEmployeeListReader implements EmployeeListReaderInterface
{
    public function __construct(private string $path) {}

    public function getIterator(): \Traversable
    {
        if (!is_readable($this->path)) {
            throw new RuntimeException("Input file not readable: {$this->path}");
        }
        $fh = fopen($this->path, 'r');
        if (!$fh) {
            throw new RuntimeException("Cannot open input: {$this->path}");
        }
        try {
            while (($line = fgets($fh)) !== false) {
                $line = trim($line);
                if ($line === '') continue;
                $parts = array_map('trim', explode(',', $line));
                if (count($parts) !== 2) {
                    throw new RuntimeException("Invalid line format: '{$line}'");
                }
                [$name, $dob] = $parts;
                $date = DateTimeImmutable::createFromFormat('Y-m-d', $dob);
                if (!$date) {
                    throw new RuntimeException("Invalid date: '{$dob}'");
                }
                yield new Employee($name, $date);
            }
        } finally {
            fclose($fh);
        }
    }
}
