<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE;

use Greenter\Sunat\GRE\Model\ModelInterface;

/**
 * Error en una petición a la API: respuesta HTTP no exitosa o fallo de conexión.
 */
class ApiException extends \Exception
{
    /**
     * @param array<string[]>|null $responseHeaders Cabeceras de la respuesta HTTP
     * @param string|null                  $responseBody    Cuerpo de la respuesta HTTP
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        private ?array $responseHeaders = null,
        private ?string $responseBody = null,
        ?\Throwable $previous = null,
        private ?ModelInterface $responseObject = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Cabeceras de la respuesta HTTP, o null si no hubo respuesta.
     *
     * @return array<string[]>|null
     */
    public function getResponseHeaders(): ?array
    {
        return $this->responseHeaders;
    }

    /**
     * Cuerpo de la respuesta HTTP, o null si no hubo respuesta.
     */
    public function getResponseBody(): ?string
    {
        return $this->responseBody;
    }

    /**
     * Error deserializado (CpeErrorValidation en HTTP 422, CpeError en HTTP 500).
     */
    public function getResponseObject(): ?ModelInterface
    {
        return $this->responseObject;
    }
}
