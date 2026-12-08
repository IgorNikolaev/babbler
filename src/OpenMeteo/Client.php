<?php

declare(strict_types=1);

namespace App\OpenMeteo;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;

readonly class Client
{
    private const int RETRY_COUNT = 10;

    private const int RETRY_DELAY_SECONDS = 5;

    private const int TIMEOUT_SECONDS = 3;

    public function __construct(private ClientInterface $http, private LoggerInterface $logger) {}

    /**
     * @param array<string, mixed> $query
     * 
     * @return array<mixed>
     */
    public function get(string $baseUrl, string $path, array $query = []): array
    {
        return $this->request('GET', $baseUrl, $path, [RequestOptions::QUERY => $query]);
    }

    /**
     * @param array<string, mixed> $options
     * 
     * @return array<mixed>
     */
    private function request(string $method, string $baseUrl, string $path, array $options): array
    {
        $contents = $this->sendRequest($method, $baseUrl . '/' . $path, array_merge([
            RequestOptions::CONNECT_TIMEOUT => self::TIMEOUT_SECONDS,
            RequestOptions::TIMEOUT => self::TIMEOUT_SECONDS,
        ], $options))->getBody()->getContents();

        $data = json_decode($contents, true, flags: JSON_THROW_ON_ERROR);

        if (!is_array($data)) {
            throw new \UnexpectedValueException('Open-Meteo API response is not array. Response: ' . $contents);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $options
     */
    private function sendRequest(string $method, string $url, array $options): ResponseInterface
    {
        $lastError = '';

        for ($retries = 0; $retries < self::RETRY_COUNT; $retries++) {
            $o = $options;

            if ($retries > 0) {
                $o = array_merge([RequestOptions::DELAY => self::RETRY_DELAY_SECONDS * 1000], $o);
            }
            try {
                return $this->http->request($method, $url, $o);
            } catch (GuzzleException $ex) {
                $this->logger->error('Unable to send request to Open-Meteo API.', ['message' => $ex->getMessage(), 'url' => $url]);

                $lastError = $ex->getMessage();
            }
        }

        throw new \RuntimeException(sprintf('Unable to send request to Open-Meteo API URL %s: %s.', $url, $lastError));
    }
}
