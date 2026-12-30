# UpstreamOS API

Developer reference for the UpstreamOS platform.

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
| [hosting](docs/hosting.md) | Create hosting plans documented |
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
  https://api.proactiveisp.com/
```

Use environment variables for credentials. Never commit secrets. Test-mode behavior for mutations must be confirmed before running them.

The Domains reference includes search, multi-SLD search, registration, renewal, transfer, transfer lock/unlock, domain information, nameserver updates, deletion and pricing. Each documented operation includes a JSON payload and its URL-encoded key=value equivalent.


## Account selection and test mode

The optional `uid` parameter can be used with any endpoint. When supplied, the API operation is associated with the user identified by that UID; when omitted, the main account is used. The optional `testmode` parameter defaults to `false`. Use `true` or `1` to enable test mode and `false` or `0` to disable it.

See [Authentication and common parameters](docs/authentication.md#common-optional-parameters) for details.
