<?php
declare(strict_types=1);

namespace CakeApp\Domain;

use DateTimeImmutable;

final class CakeDay
{
    /** @var list<string> */
    private array $names;
    private CakeType $type;

    public function __construct(
        private DateTimeImmutable $date,
        array $names = [],
        ?CakeType $type = null
    ) {
        $this->names = array_values($names);
        $this->type = $type ?? (count($names) > 1 ? CakeType::Large : CakeType::Small);
    }

    public function date(): DateTimeImmutable
    {
        return $this->date;
    }

    /** @return list<string> */
    public function names(): array
    {
        return $this->names;
    }

    public function addName(string $name): void
    {
        if (!in_array($name, $this->names, true)) {
            $this->names[] = $name;
            if (count($this->names) > 1) {
                $this->type = CakeType::Large;
            }
        }
    }

    public function setType(CakeType $type): void
    {
        $this->type = $type;
    }

    public function type(): CakeType
    {
        return $this->type;
    }
}
