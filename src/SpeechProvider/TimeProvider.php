<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use Override;
use Symfony\Contracts\Translation\TranslatorInterface;

readonly class TimeProvider implements SpeechProviderInterface
{
    use NameTrait;

    public function __construct(private TranslatorInterface $translator) {}

    #[Override]
    public function provideSpeeches(): iterable
    {
        $now = new \DateTime();

        $hours = (int) $now->format('h');

        $parts = [$hours, $this->translator->trans('provider.time.hours', ['%count%' => $hours])];

        $minutes = (int) $now->format('i');

        if ($minutes > 0) {
            $parts = [...$parts, $minutes, $this->translator->trans('provider.time.minutes', ['%count%' => $minutes])];
        }
        
        yield implode(' ', $parts);
    }
}
