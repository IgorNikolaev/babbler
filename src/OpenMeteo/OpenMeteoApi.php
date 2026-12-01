<?php

declare(strict_types=1);

namespace App\OpenMeteo;

use App\OpenMeteo\DTO\CurrentWeather;
use App\OpenMeteo\DTO\WeatherCodeEnum;

readonly class OpenMeteoApi
{
    private const string BASE_URL = 'https://api.open-meteo.com/v1';

    public function __construct(private Client $client) {}

    public function currentWeather(string $latitude, string $longitude): CurrentWeather
    {
        $data = $this->client->get(self::BASE_URL, 'forecast', ['latitude' => $latitude, 'longitude' => $longitude, 'current' => 'temperature_2m,weather_code']);

        return new CurrentWeather(WeatherCodeEnum::from($data['current']['weather_code']), (int) round($data['current']['temperature_2m']));
    }
}
