<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use Override;
use Symfony\Contracts\Translation\TranslatorInterface;

readonly class CurrentTimeProvider implements SpeechProviderInterface
{
    use NameTrait;

    public function __construct(private TranslatorInterface $translator) {}

    #[Override]
    public function provideSpeech(): string
    {
        $now = new \DateTime();

        $hours = (int) $now->format('h');

        $parts = [$hours, $this->translator->trans('provider.current_time.hours', ['%count%' => $hours])];

        $minutes = (int) $now->format('i');

        if ($minutes === 0) {
            $parts[] = $this->translator->trans('provider.current_time.exactly');
        } else {
            $parts = [...$parts, $minutes, $this->translator->trans('provider.current_time.minutes', ['%count%' => $minutes])];
        }
        
        return implode(' ', $parts);
    }
}
