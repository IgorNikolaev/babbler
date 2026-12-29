<?php

declare(strict_types=1);

namespace App\OpenMeteo\DTO;

enum ForecastEqualityEnum
{
    case None;
    case Full;
    case Code;
    case Temperature;
}
