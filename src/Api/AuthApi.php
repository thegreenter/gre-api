<?php

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Model\ApiToken;
use Greenter\Sunat\GRE\ObjectSerializer;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;

/**
 * Autenticacion contra la plataforma de seguridad de SUNAT.
 */
class AuthApi extends AbstractApi implements AuthApiInterface
{
    /** @var array<string, string[]> */
    public const contentTypes = [
        'getToken' => [
            'application/x-www-form-urlencoded',
        ],
    ];

    /**
     * Generar un nuevo token
     *
     * @param  string|null $grant_type grant_type (required)
     * @param  string|null $scope scope (required)
     * @param  string|null $client_id client_id generado en menú sol (required)
     * @param  string|null $client_secret client_secret generado en menú sol (required)
     * @param  string|null $username <Numero de RUC> + <Usuario SOL> (required)
     * @param  string|null $password Contrasena SOL (required)
     *
     * @throws ApiException on non-2xx response
     * @throws \InvalidArgumentException
     * @return ApiToken
     */
    public function getToken(?string $grant_type, ?string $scope, ?string $client_id, ?string $client_secret, ?string $username, ?string $password): ApiToken
    {
        list($response) = $this->getTokenWithHttpInfo($grant_type, $scope, $client_id, $client_secret, $username, $password);
        return $response;
    }

    /**
     * Generar un nuevo token
     *
     * @param  string|null $grant_type (required)
     * @param  string|null $scope (required)
     * @param  string|null $client_id (required)
     * @param  string|null $client_secret (required)
     * @param  string|null $username (required)
     * @param  string|null $password (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws ApiException on non-2xx response
     * @throws \InvalidArgumentException
     * @return array{0: ApiToken, 1: int, 2: string[][]} Token, HTTP status code and HTTP response headers
     */
    public function getTokenWithHttpInfo($grant_type, $scope, $client_id, $client_secret, $username, $password, string $contentType = self::contentTypes['getToken'][0])
    {
        $request = $this->getTokenRequest($grant_type, $scope, $client_id, $client_secret, $username, $password, $contentType);

        return $this->sendRequest($request, ApiToken::class);
    }

    /**
     * Generar un nuevo token (async)
     *
     * @param  string|null $grant_type (required)
     * @param  string|null $scope (required)
     * @param  string|null $client_id (required)
     * @param  string|null $client_secret (required)
     * @param  string|null $username (required)
     * @param  string|null $password (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return PromiseInterface Resolves to ApiToken
     */
    public function getTokenAsync($grant_type, $scope, $client_id, $client_secret, $username, $password, string $contentType = self::contentTypes['getToken'][0])
    {
        return $this->getTokenAsyncWithHttpInfo($grant_type, $scope, $client_id, $client_secret, $username, $password, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Generar un nuevo token (async)
     *
     * @param  string|null $grant_type (required)
     * @param  string|null $scope (required)
     * @param  string|null $client_id (required)
     * @param  string|null $client_secret (required)
     * @param  string|null $username (required)
     * @param  string|null $password (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return PromiseInterface Resolves to [ApiToken, HTTP status code, HTTP response headers]
     */
    public function getTokenAsyncWithHttpInfo($grant_type, $scope, $client_id, $client_secret, $username, $password, string $contentType = self::contentTypes['getToken'][0])
    {
        $request = $this->getTokenRequest($grant_type, $scope, $client_id, $client_secret, $username, $password, $contentType);

        return $this->sendRequestAsync($request, ApiToken::class);
    }

    /**
     * Create request for operation 'getToken'
     *
     * @param  string|null $grant_type (required)
     * @param  string|null $scope (required)
     * @param  string|null $client_id (required)
     * @param  string|null $client_secret (required)
     * @param  string|null $username (required)
     * @param  string|null $password (required)
     * @param  string $contentType The value for the Content-Type header
     *
     * @throws \InvalidArgumentException
     * @return Request
     */
    public function getTokenRequest($grant_type, $scope, $client_id, $client_secret, $username, $password, string $contentType = self::contentTypes['getToken'][0])
    {
        $formParams = [
            'grant_type' => $grant_type,
            'scope' => $scope,
            'client_id' => $client_id,
            'client_secret' => $client_secret,
            'username' => $username,
            'password' => $password,
        ];

        foreach ($formParams as $name => $value) {
            if ($value === null || $value === '') {
                throw new \InvalidArgumentException(
                    'Missing the required parameter $' . $name . ' when calling getToken'
                );
            }
        }

        $resourcePath = '/clientessol/' . ObjectSerializer::toPathValue($client_id) . '/oauth2/token/';
        $headers = $this->buildHeaders($contentType, false);

        if (stripos($headers['Content-Type'], 'application/json') !== false) {
            $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
        } else {
            $httpBody = ObjectSerializer::buildQuery($formParams);
        }

        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath,
            $headers,
            $httpBody
        );
    }
}
