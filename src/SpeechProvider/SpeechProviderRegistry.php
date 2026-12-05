<?php

declare(strict_types=1);

namespace App\SpeechProvider;

class SpeechProviderRegistry
{
    /**
     * @var array<SpeechProviderInterface>
     */
    private array $providers = [];

    public function register(SpeechProviderInterface $provider): void
    {
        $this->providers[] = $provider;
    }

    public function aggregateSpeeches(): string
    {
        $speeches = [];

        foreach ($this->providers as $provider) {
            try {
                $speeches[] = $provider->provideSpeech();
            } catch (\Throwable) {
                // TODO: Log.
            }
        }

        return implode('. ', $speeches);
    }
}
