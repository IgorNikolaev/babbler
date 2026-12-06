<?php

declare(strict_types=1);

namespace App\OpenMeteo\DTO;

readonly class CurrentWeather
{
    public function __construct(public WeatherCodeEnum $code, public float $temperature) {}
}
