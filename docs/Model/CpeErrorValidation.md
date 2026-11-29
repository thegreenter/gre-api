# CpeErrorValidation

Error de validación. Es el `getResponseObject()` de un `ApiException` con HTTP 422.

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getCod()` / `setCod()` | string | `cod` | Código del error. |
| `getMsg()` / `setMsg()` | string | `msg` | Descripción del error. |
| `getErrors()` / `setErrors()` | [CpeError](CpeError.md)[] | `errors` | Detalle de los errores. |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
