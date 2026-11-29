<?php

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Configuration;
use Greenter\Sunat\GRE\HeaderSelector;
use Greenter\Sunat\GRE\ObjectSerializer;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Shared HTTP handling for the SUNAT GRE API clients.
 */
abstract class AbstractApi
{
    /**
     * @var ClientInterface
     */
    protected $client;

    /**
     * @var Configuration
     */
    protected $config;

    /**
     * @var HeaderSelector
     */
    protected $headerSelector;

    /**
     * @var int Host index
     */
    protected $hostIndex;

    /**
     * @param ClientInterface|null $client
     * @param Configuration|null   $config
     * @param HeaderSelector|null  $selector
     * @param int                  $hostIndex (Optional) host index to select the list of hosts
     */
    public function __construct(
        ?ClientInterface $client = null,
        ?Configuration $config = null,
        ?HeaderSelector $selector = null,
        $hostIndex = 0
    ) {
        $this->client = $client ?: new Client();
        $this->config = $config ?: $this->createDefaultConfiguration();
        $this->headerSelector = $selector ?: new HeaderSelector();
        $this->hostIndex = $hostIndex;
    }

    /**
     * Set the host index
     *
     * @param int $hostIndex Host index (required)
     */
    public function setHostIndex($hostIndex): void
    {
        $this->hostIndex = $hostIndex;
    }

    /**
     * Get the host index
     *
     * @return int Host index
     */
    public function getHostIndex()
    {
        return $this->hostIndex;
    }

    /**
     * @return Configuration
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * Configuration used when none is given to the constructor.
     */
    protected function createDefaultConfiguration(): Configuration
    {
        return new Configuration();
    }

    /**
     * Build the request headers.
     *
     * @return array<string, string>
     */
    protected function buildHeaders(string $contentType, bool $withAccessToken): array
    {
        $headers = $this->headerSelector->selectHeaders(['application/json'], $contentType, false);

        if ($withAccessToken && !empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        if ($this->config->getUserAgent()) {
            $headers = ['User-Agent' => $this->config->getUserAgent()] + $headers;
        }

        return $headers;
    }

    /**
     * Send a request and deserialize the response.
     *
     * @param string                $returnType Class of the success response
     * @param array<int, string>    $errorTypes Map of HTTP status code to the class of the error response
     *
     * @throws ApiException on non-2xx response or connection error
     * @return array{0: mixed, 1: int, 2: string[][]} Deserialized response, HTTP status code and HTTP response headers
     */
    protected function sendRequest(RequestInterface $request, string $returnType, array $errorTypes = []): array
    {
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (GuzzleException $e) {
            throw $this->createApiException($e, $errorTypes);
        }

        return $this->handleResponse($request, $response, $returnType, $errorTypes);
    }

    /**
     * Send a request asynchronously.
     *
     * @param string             $returnType Class of the success response
     * @param array<int, string> $errorTypes Map of HTTP status code to the class of the error response
     *
     * @return PromiseInterface Resolves to [deserialized response, HTTP status code, HTTP response headers]
     *                          and rejects with an ApiException.
     */
    protected function sendRequestAsync(RequestInterface $request, string $returnType, array $errorTypes = []): PromiseInterface
    {
        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function (ResponseInterface $response) use ($request, $returnType, $errorTypes) {
                    return $this->handleResponse($request, $response, $returnType, $errorTypes);
                },
                function ($reason) use ($errorTypes) {
                    if ($reason instanceof GuzzleException) {
                        throw $this->createApiException($reason, $errorTypes);
                    }

                    throw $reason;
                }
            );
    }

    /**
     * @param array<int, string> $errorTypes
     *
     * @throws ApiException
     * @return array{0: mixed, 1: int, 2: string[][]}
     */
    private function handleResponse(RequestInterface $request, ResponseInterface $response, string $returnType, array $errorTypes): array
    {
        $statusCode = $response->getStatusCode();
        $body = (string) $response->getBody();

        if ($statusCode < 200 || $statusCode > 299) {
            $exception = new ApiException(
                sprintf('[%d] Error connecting to the API (%s)', $statusCode, (string) $request->getUri()),
                $statusCode,
                $response->getHeaders(),
                $body
            );
            $this->setErrorObject($exception, $errorTypes);

            throw $exception;
        }

        $content = json_decode($body);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ApiException(
                sprintf('[%d] Invalid JSON response from the API (%s)', $statusCode, (string) $request->getUri()),
                $statusCode,
                $response->getHeaders(),
                $body
            );
        }

        return [
            ObjectSerializer::deserialize($content, $returnType, []),
            $statusCode,
            $response->getHeaders(),
        ];
    }

    /**
     * @param array<int, string> $errorTypes
     */
    private function createApiException(GuzzleException $e, array $errorTypes): ApiException
    {
        $response = $e instanceof RequestException ? $e->getResponse() : null;

        $exception = new ApiException(
            "[{$e->getCode()}] {$e->getMessage()}",
            (int) $e->getCode(),
            $response ? $response->getHeaders() : null,
            $response ? (string) $response->getBody() : null
        );
        $this->setErrorObject($exception, $errorTypes);

        return $exception;
    }

    /**
     * @param array<int, string> $errorTypes
     */
    private function setErrorObject(ApiException $exception, array $errorTypes): void
    {
        $errorType = $errorTypes[$exception->getCode()] ?? null;
        $body = $exception->getResponseBody();

        if ($errorType === null || !is_string($body) || $body === '') {
            return;
        }

        $content = json_decode($body);
        if (!is_object($content)) {
            return;
        }

        $exception->setResponseObject(
            ObjectSerializer::deserialize($content, $errorType, $exception->getResponseHeaders())
        );
    }

    /**
     * Create http client option
     *
     * @throws \RuntimeException on file opening failure
     * @return array<string, mixed> of http client options
     */
    protected function createHttpClientOption()
    {
        $options = [];
        if ($this->config->getDebug()) {
            $options[RequestOptions::DEBUG] = fopen($this->config->getDebugFile(), 'a');
            if (!$options[RequestOptions::DEBUG]) {
                throw new \RuntimeException('Failed to open the debug file: ' . $this->config->getDebugFile());
            }
        }

        return $options;
    }
}
