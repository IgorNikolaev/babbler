<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use App\Command\SpeakCommand;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Psr\Log\LoggerInterface;
use Symfony\Component\Translation\Loader\PhpFileLoader;
use Symfony\Component\Translation\Translator;
use Symfony\Contracts\Translation\TranslatorInterface;

return App::config([
    'imports' => [
        ['resource' => 'parameters.php'],
    ],
    'services' => [
        '_defaults' => [
            'autowire' => true,
            'autoconfigure' => true,
            'bind' => [
                '$command' => param('app.command'),
                '$latitude' => param('app.latitude'),
                '$longitude' => param('app.longitude'),
                '$locale' => param('app.locale'),
            ],
        ],
        'App\\' => [
            'resource' => '../src/',
        ],
        ClientInterface::class => ['class' => Client::class],
        LoggerInterface::class => [
            'class' => Logger::class,
            'arguments' => [
                '$name' => 'app',
            ],
            'calls' => [
                ['pushHandler' => [inline_service(StreamHandler::class)->arg('$stream', __DIR__ . '/../logs/app.log')]],
            ],
        ],
        SpeakCommand::class => ['public' => true],
        TranslatorInterface::class => [
            'class' => Translator::class,
            'calls' => [
                ['addLoader' => ['php', inline_service(PhpFileLoader::class)]],
                ['addResource' => ['php', __DIR__ . '/../translations/messages.ru.php', 'ru']],
            ],
        ],
    ],
]);
