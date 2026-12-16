<?php

declare(strict_types=1);

namespace Oe2i\Groy\Data\Enums;

use Oe2i\Groy\Support\Traits\Enum;

enum Gender: string
{
    use Enum;

    case Male = 'M';
    case Female = 'F';
    case NA = 'NA';
}
