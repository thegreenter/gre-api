# ApiToken

Token de acceso de la plataforma de seguridad. Lo devuelve `AuthApi::getToken()`.

| Getter / Setter | Tipo | Campo JSON | Descripción |
| --------------- | ---- | ---------- | ----------- |
| `getAccessToken()` / `setAccessToken()` | string | `access_token` | Token de acceso (Bearer). |
| `getTokenType()` / `setTokenType()` | string | `token_type` | Tipo de token. |
| `getExpiresIn()` / `setExpiresIn()` | int | `expires_in` | Vigencia del token en segundos. |

Los getters devuelven `null` si el campo no viene en la respuesta. Todos los modelos implementan
`fromArray(array $data)` y `jsonSerialize()`.

[Volver al README](../../README.md)
