# StatusResponseError

Error del proceso de un envío.

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getNumError()` / `setNumError()` | string | `numError` | Código del error. |
| `getDesError()` / `setDesError()` | string | `desError` | Descripción del error. |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
