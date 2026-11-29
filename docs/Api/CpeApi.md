# Greenter\Sunat\GRE\Api\CpeApi

Host por defecto: `https://api-cpe.sunat.gob.pe/v1` (`Configuration::HOST_CPE`).

Todas las operaciones requieren el token obtenido con [AuthApi](AuthApi.md), configurado con
`Configuration::setAccessToken()` (cabecera `Authorization: Bearer <token>`).

| Método | Petición HTTP | Descripción |
| ------ | ------------- | ----------- |
| [**enviarCpe()**](#enviarcpe) | **POST** /contribuyente/gem/comprobantes/{filename} | Permite realizar el envío del comprobante |
| [**consultarEnvio()**](#consultarenvio) | **GET** /contribuyente/gem/comprobantes/envios/{numTicket} | Permite realizar la consulta del envío realizado |

```php
$config = (new Greenter\Sunat\GRE\Configuration())
    ->setHost(Greenter\Sunat\GRE\Configuration::HOST_CPE)
    ->setAccessToken($accessToken);

$cpeApi = new Greenter\Sunat\GRE\Api\CpeApi(new GuzzleHttp\Client(), $config);
```

## `enviarCpe()`

```php
enviarCpe(string $filename, ?CpeDocument $cpe_document = null): \Greenter\Sunat\GRE\Model\CpeResponse
```

### Ejemplo

```php
$greZip = file_get_contents('20000000001-09-T001-1.zip');
$doc = (new Greenter\Sunat\GRE\Model\CpeDocument())
    ->setArchivo((new Greenter\Sunat\GRE\Model\CpeDocumentArchivo())
        ->setNomArchivo('20000000001-09-T001-1.zip')
        ->setArcGreZip(base64_encode($greZip))
        ->setHashZip(hash('sha256', $greZip))
    );

$result = $cpeApi->enviarCpe('20000000001-09-T001-1', $doc);
echo $result->getNumTicket();
```

### Parámetros

| Nombre | Tipo | Descripción |
| ------ | ---- | ----------- |
| **filename** | **string** | Nombre del archivo sin extensión: `{RUC}-{tipo}-{serie}-{numero}`. |
| **cpe_document** | [**CpeDocument**](../Model/CpeDocument.md) | Archivo ZIP en base64 y su hash SHA-256. |

### Respuesta

[**CpeResponse**](../Model/CpeResponse.md)

## `consultarEnvio()`

```php
consultarEnvio(string $ticket): \Greenter\Sunat\GRE\Model\StatusResponse
```

### Ejemplo

```php
$status = $cpeApi->consultarEnvio($ticket);
echo $status->getCodRespuesta(); // 0: correcto, 98: en proceso, 99: con error
```

### Parámetros

| Nombre | Tipo | Descripción |
| ------ | ---- | ----------- |
| **ticket** | **string** | Número de ticket (UUID) generado por el envío. |

### Respuesta

[**StatusResponse**](../Model/StatusResponse.md)

## Errores

Lanzan `Greenter\Sunat\GRE\ApiException`. En HTTP 422 `getResponseObject()` devuelve
[CpeErrorValidation](../Model/CpeErrorValidation.md) y en HTTP 500 [CpeError](../Model/CpeError.md).

Cada operación también está disponible como `*Async()`, `*WithHttpInfo()` y `*AsyncWithHttpInfo()`.
