<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use App\OpenMeteo\OpenMeteoApi;
use Override;
use Symfony\Contracts\Translation\TranslatorInterface;

readonly class CurrentWeatherProvider implements SpeechProviderInterface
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
        $weather = $this->openMeteoApi->currentWeather($this->latitude, $this->longitude);

        $temperature = (string) $weather->temperature;

        if ($weather->temperature > 0) {
            $temperature = '+' . $temperature;
        }

        return $this->translator->trans('current_weather.speech', [
            '%temperature%' => $temperature,
            '%code%' => $this->translator->trans('current_weather.code.' . $weather->code->name),
        ]);
    }
}
