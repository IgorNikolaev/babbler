<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use App\OpenMeteo\OpenMeteoApi;
use Override;
use Symfony\Contracts\Translation\TranslatorInterface;

readonly class WeatherProvider implements SpeechProviderInterface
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
        $current = $this->openMeteoApi->currentWeather($this->latitude, $this->longitude);
        $tomorrow = $this->openMeteoApi->tomorrowWeather($this->latitude, $this->longitude);

        return implode('. ', [
            $this->translator->trans('provider.weather.current', [
                '%temperature%' => $this->formatTemperature($current->temperature),
                '%code%' => $this->translator->trans($current->code->getTitle()),
            ]),
            $tomorrow->equals($current)
                ? $this->translator->trans('provider.weather.equal')
                : $this->translator->trans('provider.weather.tomorrow', [
                    '%temperature%' => $this->formatTemperature($tomorrow->temperature),
                    '%code%' => $this->translator->trans($tomorrow->code->getTitle()),
                ]),
        ]);
    }

    private function formatTemperature(int $temperature): string
    {
        $formatted = (string) $temperature;

        if ($temperature > 0) {
            $formatted = '+' . $formatted;
        }

        return $formatted;
    }
}
