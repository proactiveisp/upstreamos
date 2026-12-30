# Hosting API


> **Common parameters:** `uid`, `testmode` and `debug` are optional across all endpoints. See [Authentication and common parameters](authentication.md#common-optional-parameters) for their behavior and [Responses and errors](responses.md) for debug-dependent response formats.

The Hosting API uses `endpoint=hosting`. This reference currently documents the `create` action based on the supplied working request and response. Other hosting actions have not yet been provided.

## Create hosting plan

Creates a hosting plan for the specified domain.

**Action:** `create`  
**Endpoint:** `hosting`

### Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| `endpoint` | string | Yes | Must be `hosting`. |
| `action` | string | Yes | Must be `create`. |
| `domain` | string | Yes | Domain associated with the hosting plan. |
| `name` | string | Yes | Hosting plan name, e.g. `basic`. |
| `type` | string | Yes | Hosting type: `shared`, `saas`, `email` or `vps`. |
| `testmode` | boolean/string | No | Optional test-mode flag; defaults to `false` across endpoints. |
| `uid` | string | No | Optional user ID. Uses the associated user's account when supplied; otherwise uses the main account. |

### JSON payload

```json
{
  "endpoint": "hosting",
  "action": "create",
  "domain": "yvvtttbetguys.co.za",
  "name": "basic",
  "type": "shared",
  "testmode": true,
  "uid": "1234567890"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=hosting&action=create&domain=yvvtttbetguys.co.za&name=basic&type=shared&testmode=true&uid=1234567890
```

### Example response

```json
{
  "status": "success",
  "microtime": 21.05856204032898,
  "results_count": 1,
  "results": [
    "shared created"
  ]
}
```

The example response confirms creation of a `shared` hosting plan. Equivalent success responses for `saas`, `email` and `vps` have not yet been supplied.

[PHP example](../examples/php/hosting-create.php) · [cURL example](../examples/curl/hosting-create.sh)

## Supported hosting types

| Value | Description |
|---|---|
| `shared` | Shared hosting |
| `saas` | SaaS hosting |
| `email` | Email hosting |
| `vps` | Virtual private server hosting |
