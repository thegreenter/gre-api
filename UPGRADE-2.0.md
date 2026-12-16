# Migrar de 1.x a 2.0

La versión 2.0 deja de usar el código generado por OpenAPI Generator. Los nombres de las clases,
operaciones, getters y setters se mantienen; lo que cambia es lo siguiente.

## Requisitos

- **PHP 8.1** o posterior (antes 7.4).
- `guzzlehttp/guzzle` ^7.5 o ^8.0, y `guzzlehttp/psr7` ^2.4.5 o ^3.0.

## Clientes (`AuthApi`, `CpeApi`)

- El constructor es `new CpeApi(?ClientInterface $client = null, ?Configuration $config = null)`.
  Se quitaron el `HeaderSelector` y el `$hostIndex`, junto con `setHostIndex()`/`getHostIndex()`.
- Todos los parámetros son `string` y obligatorios: un valor vacío lanza `InvalidArgumentException`.
  Se quitó el parámetro `$contentType` de los métodos `*WithHttpInfo`, `*Async` y `*Request`,
  y la constante `contentTypes`.
- `enviarCpe()` exige el `CpeDocument` (antes era opcional).
- Los parámetros pasaron a camelCase. Solo afecta si usas argumentos con nombre:

  | 1.x | 2.0 |
  | --- | --- |
  | `getToken(grant_type:, client_id:, client_secret:, …)` | `getToken(grantType:, clientId:, clientSecret:, …)` |
  | `enviarCpe(filename:, cpe_document:)` | `enviarCpe(filename:, cpeDocument:)` |
  | `consultarEnvioWithHttpInfo(num_ticket:)` | `consultarEnvioWithHttpInfo(ticket:)` |

- Los métodos `*Request()` devuelven `Psr\Http\Message\RequestInterface`.

## Modelos

- Son clases `final` con propiedades tipadas. Se mantienen los getters y setters fluidos:

  ```php
  $doc = (new CpeDocument())
      ->setArchivo((new CpeDocumentArchivo())->setNomArchivo('…')->setArcGreZip('…')->setHashZip('…'));
  ```

- Ya no implementan `ArrayAccess` (`$model['nom_archivo']`) ni `__toString()`, y el constructor
  ya no recibe un array. Para crear un modelo desde un array usa `fromArray()` con los nombres de
  campo de la API:

  ```php
  // 1.x
  $archivo = new CpeDocumentArchivo(['nom_archivo' => 'file.zip']);
  // 2.0
  $archivo = CpeDocumentArchivo::fromArray(['nomArchivo' => 'file.zip']);
  ```

- Se quitaron los métodos de metadatos del generador: `openAPITypes()`, `openAPIFormats()`,
  `attributeMap()`, `setters()`, `getters()`, `getModelName()`, `listInvalidProperties()`, `valid()`,
  `isNullable()`, `isNullableSetToNull()` y `toHeaderValue()`.
- Los setters reciben tipos estrictos (`string`, `int`, …) y lanzan `TypeError` con `null`,
  en lugar de `InvalidArgumentException`.
- `CpeResponse::getFecRecepcion()` devuelve `\DateTimeImmutable` (antes `\DateTime`).
- `StatusResponse` tiene las constantes `COD_OK`, `COD_EN_PROCESO` y `COD_ERROR`.

## `ObjectSerializer` y `HeaderSelector`

Se eliminaron. Para serializar un modelo usa `json_encode($model)`, y para deserializarlo
`Modelo::fromArray(json_decode($json, true))`.

## `Configuration`

Se quitaron las opciones genéricas que esta API no usa: `setApiKey()`, `setApiKeyPrefix()`,
`getApiKeyWithPrefix()`, `setUsername()`, `setPassword()`, `setBooleanFormatForQueryString()`,
`setTempFolderPath()`, `toDebugReport()` y `getHostString()` (con sus getters).
`getHostFromSettings()` ya no recibe `$variables`.

Los métodos que quedan son tipados (`setHost(string)`, `setDebug(bool)`, …). `setHost()` quita la
`/` final y el `User-Agent` por defecto es `greenter/gre-api`.

## `ApiException`

- `getResponseObject()` devuelve `?ModelInterface` (`CpeErrorValidation` en HTTP 422, `CpeError` en
  HTTP 500) y se quitó `setResponseObject()`.
- `getResponseBody()` devuelve `?string`.
- `getPrevious()` devuelve la excepción original de Guzzle.
