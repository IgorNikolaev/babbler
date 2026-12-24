<?php

declare(strict_types=1);

namespace App\OpenMeteo\DTO;

readonly class WeatherForecast
{
    public int $temperature;

    public function __construct(public WeatherCodeEnum $code, float $temperature)
    {
        $this->temperature = (int) round($temperature);
    }
    
    public function equals(WeatherForecast $other): bool
    {
        return $other->code === $this->code and $other->temperature === $this->temperature;
    }
}
