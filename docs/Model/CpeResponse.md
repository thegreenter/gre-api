# CpeResponse

Respuesta del envío de un comprobante. La devuelve `CpeApi::enviarCpe()`.

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getNumTicket()` / `setNumTicket()` | string | `numTicket` | Número de ticket (UUID) para consultar el envío. |
| `getFecRecepcion()` / `setFecRecepcion()` | \DateTimeImmutable | `fecRecepcion` | Fecha de recepción. El setter acepta cualquier `\DateTimeInterface`. |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
