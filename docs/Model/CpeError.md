# CpeError

Error de la API. Es el `getResponseObject()` de un `ApiException` con HTTP 500, y el detalle de cada error de [CpeErrorValidation](CpeErrorValidation.md).

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getCod()` / `setCod()` | string | `cod` | Código del error. |
| `getMsg()` / `setMsg()` | string | `msg` | Descripción del error. |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
