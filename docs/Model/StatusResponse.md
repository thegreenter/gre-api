# StatusResponse

Estado del envío. Lo devuelve `CpeApi::consultarEnvio()`.

Constantes para `getCodRespuesta()`: `StatusResponse::COD_OK` (`0`), `StatusResponse::COD_EN_PROCESO` (`98`) y `StatusResponse::COD_ERROR` (`99`).

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getCodRespuesta()` / `setCodRespuesta()` | string | `codRespuesta` | Código de respuesta (0: envío OK, 98: en proceso, 99: envío con error). |
| `getError()` / `setError()` | [StatusResponseError](StatusResponseError.md) | `error` | Error del proceso, si `codRespuesta` es 99. |
| `getArcCdr()` / `setArcCdr()` | string | `arcCdr` | CDR generado (ZIP en base64). |
| `getIndCdrGenerado()` / `setIndCdrGenerado()` | string | `indCdrGenerado` | Indicador de generación de CDR (1: sí, 0: no). |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
