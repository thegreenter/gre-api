# Greenter GRE Api

[![CI](https://github.com/thegreenter/gre-api/actions/workflows/ci.yml/badge.svg)](https://github.com/thegreenter/gre-api/actions/workflows/ci.yml)

Cliente PHP para la nueva plataforma de Guías de Remisión Electrónica (GRE) de SUNAT.

### Requerimientos

- PHP 8.1 o posterior.
- Extensión `json` (se recomienda `curl`).
- [Guzzle](https://docs.guzzlephp.org) 7.5 o 8.

> ¿Vienes de la versión 1.x? Revisa la [guía de migración](UPGRADE-2.0.md).

### Instalacion

Instalar via [Composer](https://getcomposer.org/):

```bash
composer require greenter/gre-api
```

## Uso

Primero es necesario obtener el `client_id` y `client_secret` desde el portal de SUNAT, puedes seguir la [guía oficial](https://cpe.sunat.gob.pe/sites/default/files/inline-files/Manual_Servicios_GRE.pdf).

### Obtener token

```php
<?php

use Greenter\Sunat\GRE\Api\AuthApi;
use Greenter\Sunat\GRE\ApiException;

$authApi = new AuthApi(new GuzzleHttp\Client());

try {
    $token = $authApi->getToken(
        'password',
        'https://api-cpe.sunat.gob.pe',
        'client_id',        // client_id generado en menú SOL
        'client_secret',    // client_secret generado en menú SOL
        '20000000001MODDATOS', // <Numero de RUC> + <Usuario SOL>
        'moddatos'          // Contraseña SOL
    );
    $accessToken = $token->getAccessToken(); // vigencia en segundos: $token->getExpiresIn()
} catch (ApiException $e) {
    echo 'Error al obtener el token: ', $e->getMessage(), PHP_EOL;
}
```

### Enviar comprobante

```php
use Greenter\Sunat\GRE\Api\CpeApi;
use Greenter\Sunat\GRE\Configuration;
use Greenter\Sunat\GRE\Model\CpeDocument;
use Greenter\Sunat\GRE\Model\CpeDocumentArchivo;

$config = (new Configuration())
    ->setHost(Configuration::HOST_CPE)
    ->setAccessToken($accessToken);

$cpeApi = new CpeApi(new GuzzleHttp\Client(), $config);

$greZip = file_get_contents('20000000001-09-T001-1.zip');
$doc = (new CpeDocument())
    ->setArchivo((new CpeDocumentArchivo())
        ->setNomArchivo('20000000001-09-T001-1.zip')
        ->setArcGreZip(base64_encode($greZip))
        ->setHashZip(hash('sha256', $greZip))
    );

$result = $cpeApi->enviarCpe('20000000001-09-T001-1', $doc);
$ticket = $result->getNumTicket();
```

### Consultar envío

```php
use Greenter\Sunat\GRE\Model\StatusResponse;

$status = $cpeApi->consultarEnvio($ticket);

if ($status->getCodRespuesta() === StatusResponse::COD_EN_PROCESO) {
    // Volver a consultar más tarde
}

if ($status->getCodRespuesta() === StatusResponse::COD_ERROR && $status->getError() !== null) {
    echo $status->getError()->getNumError(), ' - ', $status->getError()->getDesError(), PHP_EOL;
}

// Un envío con error también puede generar CDR
if ($status->getIndCdrGenerado() === '1' && $status->getArcCdr() !== null) {
    file_put_contents('R-20000000001-09-T001-1.zip', base64_decode($status->getArcCdr()));
}
```

### Errores

Las respuestas con error lanzan `Greenter\Sunat\GRE\ApiException`. Para los códigos documentados por SUNAT,
el cuerpo de la respuesta se deserializa en `getResponseObject()`:

| HTTP | Modelo |
| ---- | ------ |
| 422  | [CpeErrorValidation](docs/Model/CpeErrorValidation.md) |
| 500  | [CpeError](docs/Model/CpeError.md) |

```php
use Greenter\Sunat\GRE\Model\CpeError;
use Greenter\Sunat\GRE\Model\CpeErrorValidation;

try {
    $cpeApi->enviarCpe('20000000001-09-T001-1', $doc);
} catch (ApiException $e) {
    $error = $e->getResponseObject();

    if ($error instanceof CpeErrorValidation) {
        foreach ($error->getErrors() ?? [] as $detail) {
            echo $detail->getCod(), ': ', $detail->getMsg(), PHP_EOL;
        }
    } elseif ($error instanceof CpeError) {
        echo $error->getCod(), ': ', $error->getMsg(), PHP_EOL;
    } else {
        echo $e->getMessage(), PHP_EOL; // error de conexión u otro código HTTP
    }
}
```

Todas las operaciones tienen una versión asíncrona (`getTokenAsync`, `enviarCpeAsync`, `consultarEnvioAsync`)
que devuelve una promesa de Guzzle, y una versión `*WithHttpInfo` que devuelve además el código y las cabeceras HTTP.

## Documentación

- [AuthApi](docs/Api/AuthApi.md)
- [CpeApi](docs/Api/CpeApi.md)

### Modelos

- [ApiToken](docs/Model/ApiToken.md)
- [CpeDocument](docs/Model/CpeDocument.md)
- [CpeDocumentArchivo](docs/Model/CpeDocumentArchivo.md)
- [CpeError](docs/Model/CpeError.md)
- [CpeErrorValidation](docs/Model/CpeErrorValidation.md)
- [CpeResponse](docs/Model/CpeResponse.md)
- [StatusResponse](docs/Model/StatusResponse.md)
- [StatusResponseError](docs/Model/StatusResponseError.md)

## Desarrollo

```bash
composer install
composer test     # PHPUnit
composer analyse  # PHPStan
```
