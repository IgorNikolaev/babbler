<?php

declare(strict_types=1);

use App\DependencyInjection\Compiler\RegisterSpeechProvidersPass;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

$container = new ContainerBuilder();

new PhpFileLoader($container, new FileLocator(__DIR__ . '/../config'))->load('services.php');

$container->addCompilerPass(new RegisterSpeechProvidersPass());
$container->compile();

return $container;
