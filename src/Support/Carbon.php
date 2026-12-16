<?php

declare(strict_types=1);

namespace Groy\Support;

use Carbon\CarbonImmutable;

final class Carbon extends CarbonImmutable
{
    public function to12HourString(): string
    {
        return $this->format('Y-m-d h:i:s A');
    }

    public function to24HourString(): string
    {
        return $this->format('Y-m-d H:i:s');
    }
}
