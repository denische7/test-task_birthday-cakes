<?php
declare(strict_types=1);

namespace CakeApp\IO;

use CakeApp\Domain\Employee;

/** @extends \IteratorAggregate<int, Employee> */
interface EmployeeListReaderInterface extends \IteratorAggregate
{
    /** @return \Traversable<int, Employee> */
    public function getIterator(): \Traversable;
}
