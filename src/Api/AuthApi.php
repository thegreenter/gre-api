<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Model\ApiToken;
use GuzzleHttp\Promise\PromiseInterface;
use Psr\Http\Message\RequestInterface;

/**
 * Autenticación contra la plataforma de seguridad de SUNAT.
 */
class AuthApi extends AbstractApi implements AuthApiInterface
{
    public function getToken(string $grantType, string $scope, string $clientId, string $clientSecret, string $username, string $password): ApiToken
    {
        return $this->getTokenWithHttpInfo($grantType, $scope, $clientId, $clientSecret, $username, $password)[0];
    }

    /**
     * Igual que getToken(), devolviendo también el código y las cabeceras HTTP.
     *
     * @throws ApiException
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return array{0: ApiToken, 1: int, 2: array<string[]>}
     */
    public function getTokenWithHttpInfo(string $grantType, string $scope, string $clientId, string $clientSecret, string $username, string $password): array
    {
        $request = $this->getTokenRequest($grantType, $scope, $clientId, $clientSecret, $username, $password);

        return $this->sendRequest($request, ApiToken::class);
    }

    /**
     * Versión asíncrona de getToken().
     *
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return PromiseInterface Se resuelve con ApiToken y se rechaza con ApiException
     */
    public function getTokenAsync(string $grantType, string $scope, string $clientId, string $clientSecret, string $username, string $password): PromiseInterface
    {
        $request = $this->getTokenRequest($grantType, $scope, $clientId, $clientSecret, $username, $password);

        return $this->sendRequestAsyncModel($request, ApiToken::class);
    }

    /**
     * Versión asíncrona de getTokenWithHttpInfo().
     *
     * @throws \InvalidArgumentException si falta un parámetro
     *
     * @return PromiseInterface Se resuelve con [ApiToken, código HTTP, cabeceras HTTP]
     */
    public function getTokenAsyncWithHttpInfo(string $grantType, string $scope, string $clientId, string $clientSecret, string $username, string $password): PromiseInterface
    {
        $request = $this->getTokenRequest($grantType, $scope, $clientId, $clientSecret, $username, $password);

        return $this->sendRequestAsync($request, ApiToken::class);
    }

    /**
     * Crea la petición para obtener el token.
     *
     * @throws \InvalidArgumentException si falta un parámetro
     */
    public function getTokenRequest(string $grantType, string $scope, string $clientId, string $clientSecret, string $username, string $password): RequestInterface
    {
        $form = [
            'grant_type' => $grantType,
            'scope' => $scope,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'username' => $username,
            'password' => $password,
        ];

        foreach ($form as $name => $value) {
            if ($value === '') {
                throw new \InvalidArgumentException("Missing the required parameter $name when calling getToken");
            }
        }

        return $this->createRequest(
            'POST',
            '/clientessol/' . rawurlencode($clientId) . '/oauth2/token/',
            ['Content-Type' => 'application/x-www-form-urlencoded'],
            http_build_query($form, '', '&', PHP_QUERY_RFC3986),
            false
        );
    }
}
