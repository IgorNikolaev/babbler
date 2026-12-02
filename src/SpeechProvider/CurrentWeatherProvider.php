<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use App\OpenMeteo\OpenMeteoApi;
use Override;

readonly class CurrentWeatherProvider implements SpeechProviderInterface
{
    public function __construct(private OpenMeteoApi $openMeteoApi, private string $latitude, private string $longitude) {}

    #[Override]
    public function provideSpeech(): string
    {
        $weather = $this->openMeteoApi->currentWeather($this->latitude, $this->longitude);

        return sprintf('На улице %s, температура %d', $weather->code->name, $weather->temperature);
    }
}
