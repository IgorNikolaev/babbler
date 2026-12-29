<?php

declare(strict_types=1);

namespace App\OpenMeteo\DTO;

readonly class Forecast
{
    public int $temperature;

    public function __construct(public WeatherCodeEnum $code, float $temperature)
    {
        $this->temperature = (int) round($temperature);
    }

    public function compare(Forecast $other): ForecastEqualityEnum
    {
        if ($other->code === $this->code and $other->temperature === $this->temperature) {
            return ForecastEqualityEnum::Full;
        }
        if ($other->code === $this->code) {
            return ForecastEqualityEnum::Code;
        }
        if ($other->temperature === $this->temperature) {
            return ForecastEqualityEnum::Temperature;
        }

        return ForecastEqualityEnum::None;
    }
}
