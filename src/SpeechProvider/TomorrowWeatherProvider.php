<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use App\OpenMeteo\OpenMeteoApi;
use App\Utils\TemperatureFormatter;
use Override;
use Symfony\Contracts\Translation\TranslatorInterface;

readonly class TomorrowWeatherProvider implements SpeechProviderInterface
{
    use NameTrait;

    public function __construct(
        private OpenMeteoApi $openMeteoApi,
        private TranslatorInterface $translator,
        private string $latitude,
        private string $longitude,
    ) {}

    #[Override]
    public function provideSpeech(): string
    {
        $weather = $this->openMeteoApi->tomorrowWeather($this->latitude, $this->longitude);

        return $this->translator->trans('tomorrow_weather.speech', [
            '%temperature_max%' => TemperatureFormatter::formatTemperature($weather->temperatureMax),
            '%code%' => $this->translator->trans('weather.code.' . $weather->code->name),
        ]);
    }
}
