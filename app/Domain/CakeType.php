<?php
declare(strict_types=1);

namespace CakeApp\Domain;

enum CakeType: string
{
    case Small = 'small';
    case Large = 'large';
}
