<?php

declare(strict_types=1);

namespace App\OpenMeteo;

use App\OpenMeteo\DTO\CurrentWeather;
use App\OpenMeteo\DTO\WeatherCodeEnum;
use App\OpenMeteo\DTO\WeatherForecast;

readonly class OpenMeteoApi
{
    private const string BASE_URL = 'https://api.open-meteo.com/v1';

    public function __construct(private Client $client) {}

    public function currentWeather(string $latitude, string $longitude): CurrentWeather
    {
        $data = $this->client->get(self::BASE_URL, 'forecast', [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'current' => 'temperature_2m,weather_code',
        ]);

        return new CurrentWeather(WeatherCodeEnum::from($data['current']['weather_code']), $data['current']['temperature_2m']);
    }

    public function tomorrowWeather(string $latitude, string $longitude): WeatherForecast
    {
        $tomorrow = new \DateTime('tomorrow')->format('Y-m-d');

        $data = $this->client->get(self::BASE_URL, 'forecast', [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'start_date' => $tomorrow,
            'end_date' => $tomorrow,
            'daily' => 'temperature_2m_max,weather_code',
        ]);

        return new WeatherForecast(WeatherCodeEnum::from($data['daily']['weather_code'][0]), $data['daily']['temperature_2m_max'][0]);
    }
}
