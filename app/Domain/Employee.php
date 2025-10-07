<?php
declare(strict_types=1);

namespace CakeApp\Domain;

use DateTimeImmutable;

final class Employee
{
    public function __construct(
        private string $name,
        private DateTimeImmutable $dateOfBirth
    ) {}

    public function name(): string
    {
        return $this->name;
    }

    public function dateOfBirth(): DateTimeImmutable
    {
        return $this->dateOfBirth;
    }

    public function birthdayInYear(int $year): DateTimeImmutable
    {
        $dob = $this->dateOfBirth;
        return new DateTimeImmutable(sprintf('%04d-%02d-%02d', $year, (int)$dob->format('m'), (int)$dob->format('d')));
    }
}
