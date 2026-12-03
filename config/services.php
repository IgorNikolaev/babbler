<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use App\Command\SpeakCommand;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;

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
            ],
        ],
        'App\\' => [
            'resource' => '../src/',
        ],
        ClientInterface::class => ['class' => Client::class],
        SpeakCommand::class => ['public' => true],
    ],
]);
