<?php

declare(strict_types=1);

namespace App\OpenMeteo;

class OpenMeteoApi
{
    private const string BASE_URL = 'https://api.open-meteo.com/v1';

    public function __construct(private readonly Client $client) {}

    public function currentTemp(string $latitude, string $longitude): int
    {
        return (int) round($this->client->get(self::BASE_URL, 'forecast', ['latitude' => $latitude, 'longitude' => $longitude, 'current' => 'temperature_2m'])['current']['temperature_2m']);
    }
}
