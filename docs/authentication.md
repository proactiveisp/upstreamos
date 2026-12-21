# Authentication

POST to `https://api.proactiveisp.com/` using HTTP Basic authentication and `application/x-www-form-urlencoded; charset=utf-8`. Encode nested fields using bracket notation. Use HTTPS with certificate verification enabled. The supplied client uses a 60-second connection and request timeout.

Set `UPSTREAMOS_USERNAME` and `UPSTREAMOS_PASSWORD` in your environment. Never place credentials in URLs.

## Test mode

Examples supplied use `true`, `false`, `1` and `0`. Their exact equivalence, default behavior, and isolation guarantees are not confirmed. Send literal strings rather than relying on PHP boolean serialization. Do not assume test mode prevents billing or registry changes.
