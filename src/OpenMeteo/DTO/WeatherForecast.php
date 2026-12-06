<?php

declare(strict_types=1);

namespace App\OpenMeteo\DTO;

readonly class WeatherForecast
{
    public function __construct(public WeatherCodeEnum $code, public float $temperatureMax) {}
}
