# Authentication

POST to `https://za.proactiveisp.com/api/` using HTTP Basic authentication and `application/x-www-form-urlencoded; charset=utf-8`. Encode nested fields using bracket notation. Use HTTPS with certificate verification enabled. The supplied client uses a 60-second connection and request timeout.

Set `UPSTREAMOS_USERNAME` and `UPSTREAMOS_PASSWORD` in your environment. Never place credentials in URLs.


## Country-based API URL and version selection

The API uses a country-specific base URL. Replace `za` with the ISO country code for another country onboarded on UpstreamOS. For South Africa, the base URL is:

```text
https://za.proactiveisp.com/api/
```

You can select an explicit API version in the URL by appending the version path, including the leading `v`:

```text
https://za.proactiveisp.com/api/v1.0/
```

Alternatively, keep the base URL and send the `HTTP_API_VERSION` HTTP header. The header value is the version number **without** the leading `v`:

```http
HTTP_API_VERSION: 1.0
```

If no version is specified in either the URL or the header, the API uses the latest available version. When using a versioned URL, the URL form is explicit; when using the header, send the version as shown above.

### PHP client version selection

The included `pisp` client defaults to the latest API version. To pin a version using the header, set `apiVersion` to the version number without `v`:

```php
$api = new pisp(getenv('UPSTREAMOS_USERNAME'), getenv('UPSTREAMOS_PASSWORD'));
$api->apiVersion = '1.0'; // Sends HTTP_API_VERSION: 1.0
```

To select a version through the URL instead, set the URL explicitly:

```php
$api->url = 'https://za.proactiveisp.com/api/v1.0/';
```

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
