<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use App\OpenMeteo\DTO\WeatherForecast;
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
            $this->translate($current, 'current'),
            $tomorrow->equals($current)
                ? $this->translator->trans('provider.weather.equal')
                : $this->translate($tomorrow, 'tomorrow'),
        ]);
    }

    private function translate(WeatherForecast $forecast, string $id): string
    {
        return $this->translator->trans('provider.weather.' . $id, [
            '%temperature%' => $this->format($forecast->temperature),
            '%code%' => $this->translator->trans($forecast->code->getTitle()),
        ]);
    }

    private function format(int $temperature): string
    {
        $formatted = (string) $temperature;

        if ($temperature > 0) {
            $formatted = '+' . $formatted;
        }

        return $formatted;
    }
}
