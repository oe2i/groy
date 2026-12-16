<?php

declare(strict_types=1);

namespace Groy\Data\Enums;

use Groy\Support\Traits\Enum;

enum Gender: string
{
    use Enum;

    case Male = 'M';
    case Female = 'F';
    case NA = 'NA';
}
