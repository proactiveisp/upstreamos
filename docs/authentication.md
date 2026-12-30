# Authentication

POST to `https://api.proactiveisp.com/` using HTTP Basic authentication and `application/x-www-form-urlencoded; charset=utf-8`. Encode nested fields using bracket notation. Use HTTPS with certificate verification enabled. The supplied client uses a 60-second connection and request timeout.

Set `UPSTREAMOS_USERNAME` and `UPSTREAMOS_PASSWORD` in your environment. Never place credentials in URLs.

## Common optional parameters

### `uid`

`uid` is optional across all endpoints. If supplied, the operation posts to or retrieves data for the user associated with that UID. If omitted, the API uses the main account. The parameter's exact validation rules and accepted UID format have not been provided.

### `testmode`

`testmode` is optional across all endpoints and defaults to `false` when omitted. The documented values are:

| Value | Meaning |
|---|---|
| `true` or `1` | Enable test mode |
| `false` or `0` | Disable test mode |

Send literal strings in URL-encoded requests rather than relying on PHP boolean serialization. Test-mode isolation guarantees have not been supplied, so confirm behavior before relying on it to prevent billing, provisioning, or registry changes.

## Payload representations

Every documented action includes a JSON representation and its URL-encoded key=value equivalent. Raw JSON request bodies are not confirmed supported. For PHP, pass an associative array to `payload()` and use literal strings for boolean test-mode flags. Nested contact objects become bracket-notation form fields.
