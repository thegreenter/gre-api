<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Configuration;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeError;
use Greenter\Sunat\GRE\Model\CpeErrorValidation;
use Greenter\Sunat\GRE\Model\CpeResponse;
use Greenter\Sunat\GRE\Model\StatusResponse;
use GuzzleHttp\Promise\PromiseInterface;
use Psr\Http\Message\RequestInterface;

/**
 * Envío y consulta de comprobantes (GRE).
 */
class CpeApi extends AbstractApi implements CpeApiInterface
{
    /**
     * Respuestas de error documentadas por SUNAT, por código HTTP.
     */
    private const ERROR_TYPES = [
        422 => CpeErrorValidation::class,
        500 => CpeError::class,
    ];

    protected function createDefaultConfiguration(): Configuration
    {
        return (new Configuration())->setHost(Configuration::HOST_CPE);
    }

    public function enviarCpe(string $filename, CpeDocument $cpeDocument): CpeResponse
    {
        return $this->enviarCpeWithHttpInfo($filename, $cpeDocument)[0];
    }

    /**
     * Igual que enviarCpe(), devolviendo también el código y las cabeceras HTTP.
     *
     * @throws ApiException
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return array{0: CpeResponse, 1: int, 2: array<string[]>}
     */
    public function enviarCpeWithHttpInfo(string $filename, CpeDocument $cpeDocument): array
    {
        return $this->sendRequest($this->enviarCpeRequest($filename, $cpeDocument), CpeResponse::class, self::ERROR_TYPES);
    }

    /**
     * Versión asíncrona de enviarCpe().
     *
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return PromiseInterface Se resuelve con CpeResponse y se rechaza con ApiException
     */
    public function enviarCpeAsync(string $filename, CpeDocument $cpeDocument): PromiseInterface
    {
        return $this->sendRequestAsyncModel($this->enviarCpeRequest($filename, $cpeDocument), CpeResponse::class, self::ERROR_TYPES);
    }

    /**
     * Versión asíncrona de enviarCpeWithHttpInfo().
     *
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return PromiseInterface Se resuelve con [CpeResponse, código HTTP, cabeceras HTTP]
     */
    public function enviarCpeAsyncWithHttpInfo(string $filename, CpeDocument $cpeDocument): PromiseInterface
    {
        return $this->sendRequestAsync($this->enviarCpeRequest($filename, $cpeDocument), CpeResponse::class, self::ERROR_TYPES);
    }

    /**
     * Crea la petición para enviar un comprobante.
     *
     * @throws \InvalidArgumentException si falta un parámetro
     */
    public function enviarCpeRequest(string $filename, CpeDocument $cpeDocument): RequestInterface
    {
        if ($filename === '') {
            throw new \InvalidArgumentException('Missing the required parameter filename when calling enviarCpe');
        }

        return $this->createRequest(
            'POST',
            '/contribuyente/gem/comprobantes/' . rawurlencode($filename),
            ['Content-Type' => 'application/json'],
            $this->encodeJson($cpeDocument)
        );
    }

    public function consultarEnvio(string $ticket): StatusResponse
    {
        return $this->consultarEnvioWithHttpInfo($ticket)[0];
    }

    /**
     * Igual que consultarEnvio(), devolviendo también el código y las cabeceras HTTP.
     *
     * @throws ApiException
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return array{0: StatusResponse, 1: int, 2: array<string[]>}
     */
    public function consultarEnvioWithHttpInfo(string $ticket): array
    {
        return $this->sendRequest($this->consultarEnvioRequest($ticket), StatusResponse::class, self::ERROR_TYPES);
    }

    /**
     * Versión asíncrona de consultarEnvio().
     *
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return PromiseInterface Se resuelve con StatusResponse y se rechaza con ApiException
     */
    public function consultarEnvioAsync(string $ticket): PromiseInterface
    {
        return $this->sendRequestAsyncModel($this->consultarEnvioRequest($ticket), StatusResponse::class, self::ERROR_TYPES);
    }

    /**
     * Versión asíncrona de consultarEnvioWithHttpInfo().
     *
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return PromiseInterface Se resuelve con [StatusResponse, código HTTP, cabeceras HTTP]
     */
    public function consultarEnvioAsyncWithHttpInfo(string $ticket): PromiseInterface
    {
        return $this->sendRequestAsync($this->consultarEnvioRequest($ticket), StatusResponse::class, self::ERROR_TYPES);
    }

    /**
     * Crea la petición para consultar un envío.
     *
     * @throws \InvalidArgumentException si falta un parámetro
     */
    public function consultarEnvioRequest(string $ticket): RequestInterface
    {
        if ($ticket === '') {
            throw new \InvalidArgumentException('Missing the required parameter ticket when calling consultarEnvio');
        }

        return $this->createRequest('GET', '/contribuyente/gem/comprobantes/envios/' . rawurlencode($ticket));
    }
}
