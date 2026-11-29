<?php

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Configuration;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeError;
use Greenter\Sunat\GRE\Model\CpeErrorValidation;
use Greenter\Sunat\GRE\Model\CpeResponse;
use Greenter\Sunat\GRE\Model\StatusResponse;
use Greenter\Sunat\GRE\ObjectSerializer;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;

/**
 * Envio y consulta de comprobantes (GRE).
 */
class CpeApi extends AbstractApi implements CpeApiInterface
{
    /** @var array<string, string[]> */
    public const contentTypes = [
        'consultarEnvio' => [
            'application/json',
        ],
        'enviarCpe' => [
            'application/json',
        ],
    ];

    /**
     * Error responses documented by SUNAT, by HTTP status code.
     */
    private const ERROR_TYPES = [
        422 => CpeErrorValidation::class,
        500 => CpeError::class,
    ];

    protected function createDefaultConfiguration(): Configuration
    {
        return (new Configuration())->setHost(Configuration::HOST_CPE);
    }

    /**
     * Permite realizar la consulta del envío realizado
     *
     * @param  string $ticket Número de ticket (UUID) generado por el envío realizado (required)
     *
     * @throws ApiException on non-2xx response
     * @throws \InvalidArgumentException
     * @return StatusResponse
     */
    public function consultarEnvio(string $ticket): StatusResponse
    {
        list($response) = $this->consultarEnvioWithHttpInfo($ticket);
        return $response;
    }

    /**
     * Permite realizar la consulta del envío realizado
     *
     * @param  string $num_ticket Número de ticket (UUID) generado por el envío realizado (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws ApiException on non-2xx response
     * @throws \InvalidArgumentException
     * @return array{0: StatusResponse, 1: int, 2: string[][]} Response, HTTP status code and HTTP response headers
     */
    public function consultarEnvioWithHttpInfo(string $num_ticket, string $contentType = self::contentTypes['consultarEnvio'][0])
    {
        $request = $this->consultarEnvioRequest($num_ticket, $contentType);

        return $this->sendRequest($request, StatusResponse::class, self::ERROR_TYPES);
    }

    /**
     * Permite realizar la consulta del envío realizado (async)
     *
     * @param  string $num_ticket Número de ticket (UUID) generado por el envío realizado (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return PromiseInterface Resolves to StatusResponse
     */
    public function consultarEnvioAsync(string $num_ticket, string $contentType = self::contentTypes['consultarEnvio'][0])
    {
        return $this->consultarEnvioAsyncWithHttpInfo($num_ticket, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Permite realizar la consulta del envío realizado (async)
     *
     * @param  string $num_ticket Número de ticket (UUID) generado por el envío realizado (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return PromiseInterface Resolves to [StatusResponse, HTTP status code, HTTP response headers]
     */
    public function consultarEnvioAsyncWithHttpInfo(string $num_ticket, string $contentType = self::contentTypes['consultarEnvio'][0])
    {
        $request = $this->consultarEnvioRequest($num_ticket, $contentType);

        return $this->sendRequestAsync($request, StatusResponse::class, self::ERROR_TYPES);
    }

    /**
     * Create request for operation 'consultarEnvio'
     *
     * @param  string $num_ticket Número de ticket (UUID) generado por el envío realizado (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return Request
     */
    public function consultarEnvioRequest(string $num_ticket, string $contentType = self::contentTypes['consultarEnvio'][0])
    {
        if ($num_ticket === '') {
            throw new \InvalidArgumentException(
                'Missing the required parameter $num_ticket when calling consultarEnvio'
            );
        }

        $resourcePath = '/contribuyente/gem/comprobantes/envios/' . ObjectSerializer::toPathValue($num_ticket);

        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath,
            $this->buildHeaders($contentType, true)
        );
    }

    /**
     * Permite realizar el envio del comprobante
     *
     * @param  string $filename Nombre del archivo sin extension (required)
     * @param  CpeDocument|null $cpe_document cpe_document (optional)
     *
     * @throws ApiException on non-2xx response
     * @throws \InvalidArgumentException
     * @return CpeResponse
     */
    public function enviarCpe(string $filename, ?CpeDocument $cpe_document = null): CpeResponse
    {
        list($response) = $this->enviarCpeWithHttpInfo($filename, $cpe_document);
        return $response;
    }

    /**
     * Permite realizar el envio del comprobante
     *
     * @param  string $filename Nombre del archivo sin extension (required)
     * @param  CpeDocument|null $cpe_document (optional)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws ApiException on non-2xx response
     * @throws \InvalidArgumentException
     * @return array{0: CpeResponse, 1: int, 2: string[][]} Response, HTTP status code and HTTP response headers
     */
    public function enviarCpeWithHttpInfo(string $filename, ?CpeDocument $cpe_document = null, string $contentType = self::contentTypes['enviarCpe'][0])
    {
        $request = $this->enviarCpeRequest($filename, $cpe_document, $contentType);

        return $this->sendRequest($request, CpeResponse::class, self::ERROR_TYPES);
    }

    /**
     * Permite realizar el envio del comprobante (async)
     *
     * @param  string $filename Nombre del archivo sin extension (required)
     * @param  CpeDocument|null $cpe_document (optional)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return PromiseInterface Resolves to CpeResponse
     */
    public function enviarCpeAsync(string $filename, ?CpeDocument $cpe_document = null, string $contentType = self::contentTypes['enviarCpe'][0])
    {
        return $this->enviarCpeAsyncWithHttpInfo($filename, $cpe_document, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Permite realizar el envio del comprobante (async)
     *
     * @param  string $filename Nombre del archivo sin extension (required)
     * @param  CpeDocument|null $cpe_document (optional)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return PromiseInterface Resolves to [CpeResponse, HTTP status code, HTTP response headers]
     */
    public function enviarCpeAsyncWithHttpInfo(string $filename, ?CpeDocument $cpe_document = null, string $contentType = self::contentTypes['enviarCpe'][0])
    {
        $request = $this->enviarCpeRequest($filename, $cpe_document, $contentType);

        return $this->sendRequestAsync($request, CpeResponse::class, self::ERROR_TYPES);
    }

    /**
     * Create request for operation 'enviarCpe'
     *
     * @param  string $filename Nombre del archivo sin extension (required)
     * @param  CpeDocument|null $cpe_document (optional)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return Request
     */
    public function enviarCpeRequest(string $filename, ?CpeDocument $cpe_document = null, string $contentType = self::contentTypes['enviarCpe'][0])
    {
        if ($filename === '') {
            throw new \InvalidArgumentException(
                'Missing the required parameter $filename when calling enviarCpe'
            );
        }

        $resourcePath = '/contribuyente/gem/comprobantes/' . ObjectSerializer::toPathValue($filename);
        $headers = $this->buildHeaders($contentType, true);

        $httpBody = '';
        if ($cpe_document !== null) {
            $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($cpe_document));
        }

        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath,
            $headers,
            $httpBody
        );
    }
}
