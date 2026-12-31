# UpstreamOS API

Developer reference for the UpstreamOS platform.

## API URL and versioning

The API URL is country-based. Replace `za` with the ISO country code for any country onboarded on UpstreamOS. The South African base URL is `https://za.proactiveisp.com/api/`.

To pin a version, use a versioned URL such as `https://za.proactiveisp.com/api/v1.0/`, or send the `HTTP_API_VERSION: 1.0` header (the header value omits the leading `v`). If no version is specified, the latest API version is used. See [Authentication and versioning](docs/authentication.md).

## Getting started

- [Authentication and requests](docs/authentication.md)
- [Response and error handling](docs/responses.md)
- [PHP examples](examples/php/)
- [cURL examples](examples/curl/)

## Endpoints

| Endpoint | Reference status |
|---|---|
| [account](docs/account.md) | Pending API details |
| [wallet](docs/wallet.md) | Pending API details |
| [vouchers](docs/vouchers.md) | Pending API details |
| [domains](docs/domains.md) | Initial reference available |
| [hosting](docs/hosting.md) | Create, delete and change hosting actions documented |
| [network](docs/network.md) | Pending API details |
| [services](docs/services.md) | Pending API details |
| [orders](docs/orders.md) | Pending API details |
| [leads](docs/leads.md) | Pending API details |

## Quick start

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "search",
  "testmode": true,
  "domain": "example.co.za"
}
```

### Key=value payload

```text
endpoint=domains&action=search&testmode=true&domain=example.co.za
```

JSON is a documentation representation; send URL-encoded form data as shown below.

### cURL

```bash
curl --user "$UPSTREAMOS_USERNAME:$UPSTREAMOS_PASSWORD" \
  --data-urlencode "endpoint=domains" \
  --data-urlencode "action=search" \
  --data-urlencode "testmode=true" \
  --data-urlencode "domain=example.co.za" \
  https://za.proactiveisp.com/api/
```

Use environment variables for credentials. Never commit secrets. Test-mode behavior for mutations must be confirmed before running them.

The Domains reference includes search, multi-SLD search, registration, renewal, transfer, transfer lock/unlock, domain information, nameserver updates, deletion and pricing. The Hosting reference includes create, delete and package change actions. Each documented operation includes a JSON payload and its URL-encoded key=value equivalent.


## Common optional parameters

`uid`, `testmode` and `debug` are optional across **all endpoints**:

- `uid`: selects the associated user account; if omitted, the main account is used.
- `testmode`: defaults to `false`; use `true`/`1` to enable or `false`/`0` to disable.
- `debug`: controls diagnostic response formatting. Supplied examples show structured error objects with `true`/`1` and JSON message arrays with `false`/`0`. The default when omitted has not been confirmed.

See [Authentication and common parameters](docs/authentication.md#common-optional-parameters) and [Responses and errors](docs/responses.md) for examples and handling guidance.
