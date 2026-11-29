<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE;

/**
 * Configuración de los clientes de la API.
 */
class Configuration
{
    /** Host para obtener el token (AuthApi). */
    public const HOST_SEGURIDAD = 'https://api-seguridad.sunat.gob.pe/v1';

    /** Host para enviar y consultar comprobantes (CpeApi). */
    public const HOST_CPE = 'https://api-cpe.sunat.gob.pe/v1';

    private static ?Configuration $defaultConfiguration = null;

    private string $accessToken = '';

    private string $host = self::HOST_SEGURIDAD;

    private string $userAgent = 'greenter/gre-api';

    private bool $debug = false;

    private string $debugFile = 'php://output';

    /**
     * Token de acceso (Bearer) obtenido con AuthApi.
     */
    public function setAccessToken(string $accessToken): static
    {
        $this->accessToken = $accessToken;

        return $this;
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    /**
     * URL base de la API, sin "/" final. Ver HOST_SEGURIDAD y HOST_CPE.
     */
    public function setHost(string $host): static
    {
        $this->host = rtrim($host, '/');

        return $this;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    /**
     * Cabecera User-Agent de las peticiones. Vacío para no enviarla.
     */
    public function setUserAgent(string $userAgent): static
    {
        $this->userAgent = $userAgent;

        return $this;
    }

    public function getUserAgent(): string
    {
        return $this->userAgent;
    }

    /**
     * Activa la opción "debug" de Guzzle.
     */
    public function setDebug(bool $debug): static
    {
        $this->debug = $debug;

        return $this;
    }

    public function getDebug(): bool
    {
        return $this->debug;
    }

    /**
     * Archivo donde se escribe la salida de depuración.
     */
    public function setDebugFile(string $debugFile): static
    {
        $this->debugFile = $debugFile;

        return $this;
    }

    public function getDebugFile(): string
    {
        return $this->debugFile;
    }

    /**
     * Instancia compartida de la configuración.
     */
    public static function getDefaultConfiguration(): Configuration
    {
        if (self::$defaultConfiguration === null) {
            self::$defaultConfiguration = new Configuration();
        }

        return self::$defaultConfiguration;
    }

    public static function setDefaultConfiguration(Configuration $config): void
    {
        self::$defaultConfiguration = $config;
    }

    /**
     * Hosts de la API.
     *
     * @return list<array{url: string, description: string}>
     */
    public function getHostSettings(): array
    {
        return [
            [
                'url' => self::HOST_SEGURIDAD,
                'description' => 'Url para obtener el token de autenticacion',
            ],
            [
                'url' => self::HOST_CPE,
                'description' => 'Url para enviar comprobantes y consultar su estado',
            ],
        ];
    }

    /**
     * URL del host por índice: 0 seguridad, 1 comprobantes.
     *
     * @throws \InvalidArgumentException si el índice no existe
     */
    public function getHostFromSettings(int $index): string
    {
        $hosts = $this->getHostSettings();
        if (!isset($hosts[$index])) {
            throw new \InvalidArgumentException(
                "Invalid index $index when selecting the host. Must be less than " . count($hosts)
            );
        }

        return $hosts[$index]['url'];
    }
}
