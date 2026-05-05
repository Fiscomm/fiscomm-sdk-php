<?php

declare(strict_types=1);

namespace Fiscomm\Sdk;

use Fiscomm\Sdk\Exceptions\FiscommApiException;
use Fiscomm\Sdk\Resources\ArchiveResource;
use Fiscomm\Sdk\Resources\AuthResource;
use Fiscomm\Sdk\Resources\ReceiptResource;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Main entry point for the Fiscomm PHP SDK.
 */
class FiscommClient
{
    private readonly Client $httpClient;
    private readonly ReceiptResource $receipts;
    private readonly ArchiveResource $archive;
    private readonly AuthResource $auth;

    public function __construct(
        string $apiKey,
        string $baseUrl = 'https://api.fiscomm.rs',
        ?HandlerStack $handlerStack = null
    ) {
        $stack = $handlerStack ?? HandlerStack::create();
        
        // Auth middleware
        $stack->push(Middleware::mapRequest(function (RequestInterface $request) use ($apiKey) {
            return $request->withHeader('Authorization', "Bearer {$apiKey}");
        }));

        $this->httpClient = new Client([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'handler'  => $stack,
            'headers'  => [
                'Accept'       => 'application/json',
                'Content-Type' => 'application/json',
            ],
            'http_errors' => true, // We'll handle errors in a custom way if needed, but Guzzle's default is fine for simple cases
        ]);

        // Wrap the client to handle exceptions and parse JSON
        $wrappedClient = new class($this->httpClient) implements \GuzzleHttp\ClientInterface {
            public function __construct(private readonly Client $inner) {}

            public function send(\Psr\Http\Message\RequestInterface $request, array $options = []): \Psr\Http\Message\ResponseInterface {
                try {
                    return $this->inner->send($request, $options);
                } catch (RequestException $e) {
                    throw $this->handleException($e);
                }
            }

            public function sendAsync(\Psr\Http\Message\RequestInterface $request, array $options = []): \GuzzleHttp\Promise\PromiseInterface {
                return $this->inner->sendAsync($request, $options);
            }

            public function request(string $method, $uri, array $options = []): \Psr\Http\Message\ResponseInterface {
                try {
                    return $this->inner->request($method, $uri, $options);
                } catch (RequestException $e) {
                    throw $this->handleException($e);
                }
            }

            public function requestAsync(string $method, $uri, array $options = []): \GuzzleHttp\Promise\PromiseInterface {
                return $this->inner->requestAsync($method, $uri, $options);
            }

            public function getConfig(?string $option = null) {
                return $this->inner->getConfig($option);
            }

            private function handleException(RequestException $e): FiscommApiException {
                $response = $e->getResponse();
                $statusCode = $response ? $response->getStatusCode() : 0;
                $body = $response ? json_decode($response->getBody()->getContents(), true) : $e->getMessage();
                
                $message = $body['message'] ?? $e->getMessage();
                return new FiscommApiException($statusCode, $body, (string)$message);
            }
        };

        $this->receipts = new ReceiptResource($wrappedClient);
        $this->archive = new ArchiveResource($wrappedClient);
        $this->auth = new AuthResource($wrappedClient);
    }

    public function receipts(): ReceiptResource
    {
        return $this->receipts;
    }

    public function archive(): ArchiveResource
    {
        return $this->archive;
    }

    public function auth(): AuthResource
    {
        return $this->auth;
    }
}
