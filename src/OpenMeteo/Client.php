<?php

declare(strict_types=1);

namespace App\OpenMeteo;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\RequestOptions;

class Client
{
    private const int TIMEOUT_SECONDS = 3;

    public function __construct(private readonly ClientInterface $http) {}

    public function get(string $baseUrl, string $path, array $query = []): array
    {
        return $this->request('GET', $baseUrl, $path, [RequestOptions::QUERY => $query]);
    }

    private function request(string $method, string $baseUrl, string $path, array $options): array
    {
        $contents = $this->http->request($method, $baseUrl . '/' . $path, array_merge([
            RequestOptions::CONNECT_TIMEOUT => self::TIMEOUT_SECONDS,
            RequestOptions::TIMEOUT => self::TIMEOUT_SECONDS,
        ], $options))->getBody()->getContents();

        $data = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);

        if (!is_array($data)) {
            throw new \UnexpectedValueException('Open-Meteo API response is not array. Response: ' . $contents);
        }

        return $data;
    }
}
