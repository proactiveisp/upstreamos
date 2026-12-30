# Hosting API


> **Common parameters:** `uid`, `testmode` and `debug` are optional across all endpoints. See [Authentication and common parameters](authentication.md#common-optional-parameters) for their behavior and [Responses and errors](responses.md) for debug-dependent response formats.

The Hosting API uses `endpoint=hosting`. This reference documents the `create`, `delete` and `change` actions from the supplied requests and responses. Additional hosting actions can be added as their payloads and responses become available.

## Create hosting

Creates a hosting plan for the specified domain.

**Action:** `create`  
**Endpoint:** `hosting`

### Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| `endpoint` | string | Yes | Must be `hosting`. |
| `action` | string | Yes | Must be `create`. |
| `domain` | string | Conditional | Domain associated with the hosting plan. Optional in general, but required for some hosting types; the supplied example includes it. The types that require it have not yet been specified. |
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
  "uid": "YOUR_USER_ID"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=hosting&action=create&domain=yvvtttbetguys.co.za&name=basic&type=shared&testmode=true&uid=YOUR_USER_ID
```

### Example response

```json
{
  "status": "success",
  "microtime": 23.418494939804077,
  "results_count": 4,
  "results": {
    "id": "170852311",
    "type": "shared",
    "package": 212014447239,
    "expires": 1801173600
  }
}
```

The example response confirms creation of a `shared` hosting plan. Equivalent success responses for `saas`, `email` and `vps` have not yet been supplied.

[PHP example](../examples/php/hosting-create.php) · [cURL example](../examples/curl/hosting-create.sh)

The returned `results.id` (`170852311` in the example) identifies the created hosting package. Save this ID: it is required by the `delete` action. The `package` and `expires` fields are also returned; `expires` is a Unix timestamp.

## Supported hosting types

| Value | Description |
|---|---|
| `shared` | Shared hosting |
| `saas` | SaaS hosting |
| `email` | Email hosting |
| `vps` | Virtual private server hosting |


## Delete hosting

Schedules a hosting package for cancellation. The `id` must be the hosting ID returned by the `create` action (`results.id`), not the package number in `results.package`.

**Action:** `delete`  
**Endpoint:** `hosting`

### Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| `endpoint` | string | Yes | Must be `hosting`. |
| `action` | string | Yes | Must be `delete`. |
| `id` | string | Yes | Hosting ID returned by the create response. |
| `date` | string | No | Cancellation timing: `today` or `month_end`. Defaults to `today` when omitted. |
| `testmode` | boolean/string | No | Optional test-mode flag; defaults to `false`. |
| `debug` | boolean/string | No | Optional diagnostic response flag. |

The supplied delete example does not include `uid`; it therefore uses the main account under the documented common-parameter behavior. `uid` remains an optional common parameter across the API and may be included when targeting an associated user account.

### JSON payload

```json
{
  "endpoint": "hosting",
  "action": "delete",
  "id": "170852311",
  "testmode": true,
  "debug": true,
  "date": "today"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=hosting&action=delete&id=170852311&testmode=true&debug=true&date=today
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.2571589946746826,
  "results_count": 1,
  "results": [
    "Scheduled for cancellation on 2026-12-30 19:07:45."
  ]
}
```

The response confirms that cancellation was **scheduled**. It does not say that the package was immediately terminated. The supplied example uses `date=today`; `date=month_end` schedules cancellation for month-end. If `date` is omitted, it defaults to `today`.

[PHP example](../examples/php/hosting-delete.php) · [cURL example](../examples/curl/hosting-delete.sh)


## Change hosting package

Schedules a change to the hosting package associated with an existing hosting ID. The `id` is the `results.id` returned when the hosting was created; `name` is the name of the destination package.

**Action:** `change`  
**Endpoint:** `hosting`

### Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| `endpoint` | string | Yes | Must be `hosting`. |
| `action` | string | Yes | Must be `change`. |
| `id` | string | Yes | Hosting ID returned by the create action. |
| `name` | string | Yes | Name of the hosting package to change to, e.g. `standard`. |
| `testmode` | boolean/string | No | Optional test-mode flag; defaults to `false`. |
| `debug` | boolean/string | No | Optional diagnostic response flag. |

### JSON payload

```json
{
  "endpoint": "hosting",
  "action": "change",
  "id": "911649495",
  "name": "standard",
  "testmode": true,
  "debug": true
}
```

### Key=value payload (URL-encoded)

```text
endpoint=hosting&action=change&id=911649495&name=standard&testmode=true&debug=true
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.2509160041809082,
  "results_count": 1,
  "results": [
    "Scheduled for change on 2026-12-30 21:41:30."
  ]
}
```

The response confirms that the package change was **scheduled** for the reported date and time; it does not confirm that the change has already completed. The supplied example uses `testmode=true`.

[PHP example](../examples/php/hosting-change.php) · [cURL example](../examples/curl/hosting-change.sh)
