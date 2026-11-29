# CpeDocumentArchivo

Archivo ZIP del comprobante.

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getNomArchivo()` / `setNomArchivo()` | string | `nomArchivo` | Nombre del archivo ZIP, por ejemplo `20000000001-09-T001-1.zip`. |
| `getArcGreZip()` / `setArcGreZip()` | string | `arcGreZip` | Contenido del archivo ZIP en base64. |
| `getHashZip()` / `setHashZip()` | string | `hashZip` | Hash SHA-256 del archivo ZIP. |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
