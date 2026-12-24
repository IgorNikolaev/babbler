<?php

declare(strict_types=1);

namespace App\SpeechProvider;

use Psr\Log\LoggerInterface;

class SpeechProviderRegistry
{
    private const string SEPARATOR = '. ';

    /**
     * @var array<SpeechProviderInterface>
     */
    private array $providers = [];

    public function __construct(private readonly LoggerInterface $logger) {}

    public function register(SpeechProviderInterface $provider): void
    {
        $this->providers[] = $provider;
    }

    /**
     * @param array<string> $providerNames
     */
    public function aggregateSpeeches(array $providerNames = []): string
    {
        $speeches = [];

        foreach ($this->iterateProviders($providerNames) as $provider) {
            try {
                foreach ($provider->provideSpeeches() as $speech) {
                    $speeches[] = $speech;
                }
            } catch (\Throwable $ex) {
                $this->logger->error('Unable to get speeches from provider.', [
                    'message' => $ex->getMessage(),
                    'provider' => $provider->getName(),
                ]);
            }
        }

        return implode(self::SEPARATOR, $speeches);
    }

    /**
     * @param array<string> $providerNames
     * 
     * @return iterable<SpeechProviderInterface>
     */
    private function iterateProviders(array $providerNames): iterable
    {
        if (empty($providerNames)) {
            foreach ($this->providers as $provider) {
                yield $provider;
            }
        }
        foreach ($providerNames as $key => $name) {
            foreach ($this->providers as $provider) {
                if ($provider->getName() === $name) {
                    unset($providerNames[$key]);

                    yield $provider;

                    continue 2;
                }
            }
        }
        if (!empty($providerNames)) {
            throw new \InvalidArgumentException(sprintf('Speech providers "%s" do not exist.', implode('", "', $providerNames)));
        }
    }
}
