<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Api;

use Greenter\Sunat\GRE\ApiException;
use Greenter\Sunat\GRE\Model\ApiToken;

interface AuthApiInterface
{
    /**
     * Generar un nuevo token.
     *
     * @param string $grantType    Siempre "password"
     * @param string $scope        Siempre "https://api-cpe.sunat.gob.pe"
     * @param string $clientId     client_id generado en menú SOL
     * @param string $clientSecret client_secret generado en menú SOL
     * @param string $username     <Numero de RUC> + <Usuario SOL>
     * @param string $password     Contraseña SOL
     *
     * @throws ApiException
     * @throws \InvalidArgumentException si falta un parámetro
     */
    public function getToken(string $grantType, string $scope, string $clientId, string $clientSecret, string $username, string $password): ApiToken;
}
