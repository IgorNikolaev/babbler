<?php

declare(strict_types=1);

namespace App\DependencyInjection\Compiler;

use App\SpeechProvider\SpeechProviderRegistry;
use Override;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

readonly class RegisterSpeechProvidersPass implements CompilerPassInterface
{
    #[Override]
    public function process(ContainerBuilder $container): void
    {
        $providers = $container->getParameter('app.providers');

        if (empty($providers)) {
            return;
        }
        if (!is_array($providers)) {
            $providers = [$providers];
        }

        $registry = $container->getDefinition(SpeechProviderRegistry::class);

        foreach ($providers as $provider) {
            $registry->addMethodCall('register', [new Reference($provider)]);
        }
    }
}
