# Authentication

POST to `https://api.proactiveisp.com/` using HTTP Basic authentication and `application/x-www-form-urlencoded; charset=utf-8`. Encode nested fields using bracket notation. Use HTTPS with certificate verification enabled. The supplied client uses a 60-second connection and request timeout.

Set `UPSTREAMOS_USERNAME` and `UPSTREAMOS_PASSWORD` in your environment. Never place credentials in URLs.

## Common optional parameters (all endpoints)

The following parameters are optional and can be used with **every API endpoint**. They are independent of the endpoint-specific `action` and payload fields.

### `uid` — account context

`uid` is optional across the entire API. If supplied, the operation posts data to or retrieves data for the user associated with that UID. If omitted, the API uses the main account. The exact validation rules and accepted UID format have not been provided.

### `testmode` — test execution

`testmode` is optional across the entire API and defaults to `false` when omitted.

| Value | Meaning |
|---|---|
| `true` or `1` | Enable test mode |
| `false` or `0` | Disable test mode |
| Omitted | Defaults to `false` |

### `debug` — response diagnostics

`debug` is optional across the entire API. The supplied examples show that it affects the shape of an error response:

| Value | Observed response style |
|---|---|
| `true` or `1` | Structured response object containing fields such as `status`, `microtime`, `messages_count` and `messages` |
| `false` or `0` | A JSON array containing the error message string(s) |
| Omitted | Optional; default behavior has not been confirmed |

Example request with debugging enabled:

```json
{
  "endpoint": "hosting",
  "action": "create",
  "domain": "yvvtttbetguys.co.za",
  "name": "basic",
  "type": "shared",
  "uid": "7594813266",
  "testmode": true,
  "debug": true
}
```

Key=value equivalent:

```text
endpoint=hosting&action=create&domain=yvvtttbetguys.co.za&name=basic&type=shared&uid=7594813266&testmode=true&debug=true
```

Observed error response when `debug=true` (or `1`):

```json
{
  "status": "error",
  "microtime": 0.3377711772918701,
  "messages_count": 1,
  "messages": [
    "(XID 868gdg) The domain \"yvvtttbetguys.co.za\" already exists in the userdata."
  ]
}
```

Observed error response when `debug=false` (or `0`):

```json
[
  "(XID eyhv4x) The domain \"yvvtttbetguys.co.za\" already exists in the userdata."
]
```

The XID values are example diagnostic identifiers and will vary. The examples establish a difference in response shape; they do not establish that `debug` changes whether an operation succeeds. Client code should tolerate both an object-style response and an array-style response when debug settings may vary.

### Combining common parameters

All three parameters can be supplied together, independently of the endpoint:

```text
endpoint=hosting&action=create&domain=example.co.za&name=basic&type=shared&uid=7594813266&testmode=1&debug=1
```

Omit any common parameter that is not needed. Do not send an empty `uid` unless the API specifically requires it.

## Payload representations

Every documented action includes a JSON representation and its URL-encoded key=value equivalent. Raw JSON request bodies are not confirmed supported. For PHP, pass an associative array to `payload()` and use literal strings for boolean test-mode flags. Nested contact objects become bracket-notation form fields.
