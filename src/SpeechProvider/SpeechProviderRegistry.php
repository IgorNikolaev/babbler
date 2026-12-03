<?php

declare(strict_types=1);

namespace App\SpeechProvider;

class SpeechProviderRegistry
{
    private array $providers = [];

    public function register(SpeechProviderInterface $provider): void
    {
        $this->providers[] = $provider;
    }

    public function aggregateSpeeches(): string
    {
        return implode('. ', array_map(fn (SpeechProviderInterface $p): string => $p->provideSpeech(), $this->providers));
    }
}
