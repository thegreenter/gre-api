# Greenter\Sunat\GRE\Api\AuthApi

Host por defecto: `https://api-seguridad.sunat.gob.pe/v1` (`Configuration::HOST_SEGURIDAD`).

| Método | Petición HTTP | Descripción |
| ------ | ------------- | ----------- |
| [**getToken()**](#gettoken) | **POST** /clientessol/{client_id}/oauth2/token/ | Generar un nuevo token |

## `getToken()`

```php
getToken(string $grantType, string $scope, string $clientId, string $clientSecret, string $username, string $password): \Greenter\Sunat\GRE\Model\ApiToken
```

### Ejemplo

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

$authApi = new Greenter\Sunat\GRE\Api\AuthApi(new GuzzleHttp\Client());

try {
    $token = $authApi->getToken(
        'password',
        'https://api-cpe.sunat.gob.pe',
        'client_id',
        'client_secret',
        '20000000001MODDATOS',
        'moddatos'
    );
    echo $token->getAccessToken();
} catch (Greenter\Sunat\GRE\ApiException $e) {
    echo 'Error al obtener el token: ', $e->getMessage(), PHP_EOL;
}
```

### Parámetros

| Nombre | Tipo | Descripción |
| ------ | ---- | ----------- |
| **grantType** | **string** | Siempre `password`. |
| **scope** | **string** | Siempre `https://api-cpe.sunat.gob.pe`. |
| **clientId** | **string** | client_id generado en menú SOL. |
| **clientSecret** | **string** | client_secret generado en menú SOL. |
| **username** | **string** | `<Numero de RUC>` + `<Usuario SOL>`. |
| **password** | **string** | Contraseña SOL. |

### Respuesta

[**ApiToken**](../Model/ApiToken.md)

### Cabeceras HTTP

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

Un parámetro vacío lanza `InvalidArgumentException`.

También disponible como `getTokenAsync()`, `getTokenWithHttpInfo()` y `getTokenAsyncWithHttpInfo()`.
