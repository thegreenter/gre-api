<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Configuration;
use Greenter\Sunat\GRE\Model\ModelInterface;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Envío de peticiones y manejo de respuestas comunes a los clientes de la API.
 */
abstract class AbstractApi
{
    protected ClientInterface $client;

    protected Configuration $config;

    public function __construct(?ClientInterface $client = null, ?Configuration $config = null)
    {
        $this->client = $client ?? new Client();
        $this->config = $config ?? $this->createDefaultConfiguration();
    }

    public function getConfig(): Configuration
    {
        return $this->config;
    }

    /**
     * Configuración usada cuando no se pasa una al constructor.
     */
    protected function createDefaultConfiguration(): Configuration
    {
        return new Configuration();
    }

    /**
     * @param array<string, string> $headers
     */
    protected function createRequest(string $method, string $path, array $headers = [], string $body = '', bool $withAccessToken = true): RequestInterface
    {
        $headers['Accept'] = 'application/json';

        if ($withAccessToken && $this->config->getAccessToken() !== '') {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        if ($this->config->getUserAgent() !== '') {
            $headers['User-Agent'] = $this->config->getUserAgent();
        }

        return new Request($method, $this->config->getHost() . $path, $headers, $body);
    }

    /**
     * Codifica un modelo como cuerpo JSON.
     */
    protected function encodeJson(ModelInterface $model): string
    {
        return json_encode($model, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Envía la petición y deserializa la respuesta.
     *
     * @template T of ModelInterface
     *
     * @param class-string<T>                            $returnType Modelo de la respuesta exitosa
     * @param array<int, class-string<ModelInterface>>   $errorTypes Modelo de la respuesta de error, por código HTTP
     *
     * @throws ApiException si la respuesta no es exitosa o falla la conexión
     *
     * @return array{0: T, 1: int, 2: array<string[]>} Respuesta, código HTTP y cabeceras HTTP
     */
    protected function sendRequest(RequestInterface $request, string $returnType, array $errorTypes = []): array
    {
        try {
            $response = $this->client->send($request, $this->createHttpClientOptions());
        } catch (GuzzleException $e) {
            throw $this->createApiException($e, $errorTypes);
        }

        return $this->handleResponse($request, $response, $returnType, $errorTypes);
    }

    /**
     * Envía la petición de forma asíncrona.
     *
     * @template T of ModelInterface
     *
     * @param class-string<T>                          $returnType Modelo de la respuesta exitosa
     * @param array<int, class-string<ModelInterface>> $errorTypes Modelo de la respuesta de error, por código HTTP
     *
     * @return PromiseInterface Se resuelve con [respuesta, código HTTP, cabeceras HTTP]
     *                          y se rechaza con ApiException.
     */
    protected function sendRequestAsync(RequestInterface $request, string $returnType, array $errorTypes = []): PromiseInterface
    {
        return $this->sendAsync(
            $request,
            fn (ResponseInterface $response) => $this->handleResponse($request, $response, $returnType, $errorTypes),
            $errorTypes
        );
    }

    /**
     * Envía la petición de forma asíncrona, resolviendo solo con el modelo de la respuesta.
     *
     * @template T of ModelInterface
     *
     * @param class-string<T>                          $returnType Modelo de la respuesta exitosa
     * @param array<int, class-string<ModelInterface>> $errorTypes Modelo de la respuesta de error, por código HTTP
     *
     * @return PromiseInterface Se resuelve con la respuesta y se rechaza con ApiException.
     */
    protected function sendRequestAsyncModel(RequestInterface $request, string $returnType, array $errorTypes = []): PromiseInterface
    {
        return $this->sendAsync(
            $request,
            fn (ResponseInterface $response) => $this->handleResponse($request, $response, $returnType, $errorTypes)[0],
            $errorTypes
        );
    }

    /**
     * @param callable(ResponseInterface): mixed       $onFulfilled
     * @param array<int, class-string<ModelInterface>> $errorTypes
     */
    private function sendAsync(RequestInterface $request, callable $onFulfilled, array $errorTypes): PromiseInterface
    {
        return $this->client
            ->sendAsync($request, $this->createHttpClientOptions())
            ->then(
                $onFulfilled,
                function ($reason) use ($errorTypes) {
                    if ($reason instanceof GuzzleException) {
                        throw $this->createApiException($reason, $errorTypes);
                    }

                    if ($reason instanceof \Throwable) {
                        throw $reason;
                    }

                    throw new \RuntimeException('The request was rejected: ' . get_debug_type($reason));
                }
            );
    }

    /**
     * @template T of ModelInterface
     *
     * @param class-string<T>                          $returnType
     * @param array<int, class-string<ModelInterface>> $errorTypes
     *
     * @throws ApiException
     *
     * @return array{0: T, 1: int, 2: array<string[]>}
     */
    private function handleResponse(RequestInterface $request, ResponseInterface $response, string $returnType, array $errorTypes): array
    {
        $statusCode = $response->getStatusCode();
        $body = (string) $response->getBody();

        if ($statusCode < 200 || $statusCode > 299) {
            throw new ApiException(
                sprintf('[%d] Error connecting to the API (%s)', $statusCode, (string) $request->getUri()),
                $statusCode,
                $response->getHeaders(),
                $body,
                null,
                $this->createErrorObject($statusCode, $body, $errorTypes)
            );
        }

        $data = $this->decodeJson($body);
        if ($data === null) {
            throw new ApiException(
                sprintf('[%d] Invalid JSON response from the API (%s)', $statusCode, (string) $request->getUri()),
                $statusCode,
                $response->getHeaders(),
                $body
            );
        }

        return [$returnType::fromArray($data), $statusCode, $response->getHeaders()];
    }

    /**
     * @param array<int, class-string<ModelInterface>> $errorTypes
     */
    private function createApiException(GuzzleException $e, array $errorTypes): ApiException
    {
        $response = $this->getExceptionResponse($e);
        $code = (int) $e->getCode();

        if ($response === null) {
            return new ApiException("[$code] {$e->getMessage()}", $code, null, null, $e);
        }

        $body = (string) $response->getBody();

        return new ApiException(
            "[$code] {$e->getMessage()}",
            $code,
            $response->getHeaders(),
            $body,
            $e,
            $this->createErrorObject($response->getStatusCode(), $body, $errorTypes)
        );
    }

    /**
     * Respuesta HTTP asociada a la excepción, si la hay.
     *
     * Guzzle 7 la expone en RequestException; Guzzle 8 solo en ResponseException (que extiende
     * RequestException), por eso se comprueba que el método exista.
     */
    private function getExceptionResponse(GuzzleException $e): ?ResponseInterface
    {
        $getResponse = [$e, 'getResponse'];
        if (!$e instanceof RequestException || !is_callable($getResponse)) {
            return null;
        }

        $response = $getResponse();

        return $response instanceof ResponseInterface ? $response : null;
    }

    /**
     * @param array<int, class-string<ModelInterface>> $errorTypes
     */
    private function createErrorObject(int $statusCode, string $body, array $errorTypes): ?ModelInterface
    {
        $errorType = $errorTypes[$statusCode] ?? null;
        if ($errorType === null) {
            return null;
        }

        $data = $this->decodeJson($body);

        return $data !== null ? $errorType::fromArray($data) : null;
    }

    /**
     * @return array<mixed>|null El JSON decodificado, o null si no es un objeto JSON válido.
     */
    private function decodeJson(string $body): ?array
    {
        try {
            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            return null;
        }

        return is_array($data) ? $data : null;
    }

    /**
     * @throws \RuntimeException si no se puede abrir el archivo de depuración
     *
     * @return array{debug?: resource}
     */
    protected function createHttpClientOptions(): array
    {
        if (!$this->config->getDebug()) {
            return [];
        }

        $debugFile = fopen($this->config->getDebugFile(), 'a');
        if ($debugFile === false) {
            throw new \RuntimeException('Failed to open the debug file: ' . $this->config->getDebugFile());
        }

        return [RequestOptions::DEBUG => $debugFile];
    }
}
