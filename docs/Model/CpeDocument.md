# CpeDocument

Cuerpo del envío de un comprobante. Se pasa a `CpeApi::enviarCpe()`.

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getArchivo()` / `setArchivo()` | [CpeDocumentArchivo](CpeDocumentArchivo.md) | `archivo` | Archivo ZIP del comprobante. |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
