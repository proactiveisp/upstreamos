# Domains API


> **Common parameters:** `uid`, `testmode` and `debug` are optional across all endpoints. See [Authentication and common parameters](authentication.md#common-optional-parameters) for their behavior and [Responses and errors](responses.md) for debug-dependent response formats.

Endpoint: `domains`. All requests below use POST form encoding and [Basic authentication](authentication.md). Examples are supplied API responses, not live tests. Prices are illustrative, not guaranteed current. JSON payloads describe request data; raw JSON request bodies are not confirmed supported. Send the corresponding URL-encoded key=value payload. Serialize boolean testmode values as literal `true` or `false` to match the examples, not PHP’s default boolean conversion. Numeric flags are retained where supplied.

## Single domain search

Action: `search`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `search` |
| `testmode` | `false` |
| `domain` | `xiigroupp.co.za` |

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "search",
  "testmode": false,
  "domain": "xiigroupp.co.za"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=search&testmode=false&domain=xiigroupp.co.za
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.44687509536743164,
  "results_count": 11,
  "results": {
    "domain": "xiigroupp.co.za",
    "available": 1,
    "available_reason": "Available",
    "requires_eppkey": 0,
    "registration_price": "99",
    "premium_price": "",
    "transfer_price": "0.0000",
    "renewal_price": "99",
    "redemption_fee": "400",
    "grace_fee": "15.0000",
    "max_years": 10
  }
}
```

Availability and EPP-key indicators are numeric in this example. `premium_price` may be empty. `max_years` is the returned limit, not a universal limit.

[PHP example](../examples/php/search.php) · [cURL example](../examples/curl/search.sh)

## Multi-SLD search

Action: `search`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `search` |
| `testmode` | `true` |
| `sld` | `xiigroupp,texaus` |
| `tld` | `co.za` |

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "search",
  "testmode": true,
  "sld": "xiigroupp,texaus",
  "tld": "co.za"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=search&testmode=true&sld=xiigroupp%2Ctexaus&tld=co.za
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.6390061378479004,
  "results_count": 2,
  "results": [
    {
      "domain": "xiigroupp.co.za",
      "available": 1,
      "available_reason": "Available",
      "requires_eppkey": 0,
      "registration_price": "99",
      "premium_price": "",
      "transfer_price": "0.0000",
      "renewal_price": "99",
      "redemption_fee": "400",
      "grace_fee": "15.0000",
      "max_years": 10
    },
    {
      "domain": "texaus.co.za",
      "available": 1,
      "available_reason": "Available",
      "requires_eppkey": 0,
      "registration_price": "99",
      "premium_price": "",
      "transfer_price": "0.0000",
      "renewal_price": "99",
      "redemption_fee": "400",
      "grace_fee": "15.0000",
      "max_years": 10
    }
  ]
}
```

[PHP example](../examples/php/multi-search.php) · [cURL example](../examples/curl/multi-search.sh)

## Update nameservers

Action: `nameservers`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `nameservers` |
| `domain` | `creditpay.co.za` |
| `ns1` | `ns1.cpns.host` |
| `ns2` | `ns2.cpns.zone` |
| `testmode` | `0` |

**Caution:** This operation may change registry state or incur charges. Confirm test-mode behavior before executing.

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "nameservers",
  "domain": "creditpay.co.za",
  "ns1": "ns1.cpns.host",
  "ns2": "ns2.cpns.zone",
  "testmode": 0
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=nameservers&domain=creditpay.co.za&ns1=ns1.cpns.host&ns2=ns2.cpns.zone&testmode=0
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.6359930038452148,
  "results_count": 1,
  "results": [
    "Domain nameservers updated, changes will reflect shortly"
  ]
}
```

[PHP example](../examples/php/nameservers.php) · [cURL example](../examples/curl/nameservers.sh)

## Delete domain

Action: `delete`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `delete` |
| `domain` | `ytttbetguys.co.za` |
| `testmode` | `true` |

**Caution:** This operation may change registry state or incur charges. Confirm test-mode behavior before executing.

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "delete",
  "domain": "ytttbetguys.co.za",
  "testmode": true
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=delete&domain=ytttbetguys.co.za&testmode=true
```

### Example response

```json
{
  "status": "error",
  "microtime": 0.2545809745788574,
  "messages_count": 1,
  "messages": [
    "Domain not found"
  ]
}
```

Only a failure response was supplied; successful deletion behavior is not confirmed.

[PHP example](../examples/php/delete.php) · [cURL example](../examples/curl/delete.sh)

## Register domain

Action: `register`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `register` |
| `domain` | `ytttbetguys.co.za` |
| `years` | `1` |
| `testmode` | `true` |
| `contacts` | `Nested contact records` |

Contact roles: `admin`, `billing`, `registrant`, `tech`. Each role uses the following fields: `firstname`, `lastname`, `company`, `address1`, `address2`, `suburb`, `city`, `state`, `zip`, `country`, `email`, `phone`, `fax`. Required versus optional fields have not been verified. Contact values below are illustrative replacements; use valid customer details.

**Caution:** This operation may change registry state or incur charges. Confirm test-mode behavior before executing.

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "register",
  "domain": "ytttbetguys.co.za",
  "years": 1,
  "testmode": true,
  "contacts": {
    "admin": {
      "firstname": "John",
      "lastname": "Doe",
      "company": "Example Inc.",
      "address1": "123 Main Street",
      "address2": "Suite 400",
      "suburb": "Mamelodi",
      "city": "Pretoria",
      "state": "Gauteng",
      "zip": "0122",
      "country": "za",
      "email": "john.doe@example.com",
      "phone": "+27000000000",
      "fax": ""
    },
    "billing": {
      "firstname": "John",
      "lastname": "Doe",
      "company": "Example Inc.",
      "address1": "123 Main Street",
      "address2": "Suite 400",
      "suburb": "Mamelodi",
      "city": "Pretoria",
      "state": "Gauteng",
      "zip": "0122",
      "country": "za",
      "email": "john.doe@example.com",
      "phone": "+27000000000",
      "fax": ""
    },
    "registrant": {
      "firstname": "John",
      "lastname": "Doe",
      "company": "Example Inc.",
      "address1": "123 Main Street",
      "address2": "Suite 400",
      "suburb": "Mamelodi",
      "city": "Pretoria",
      "state": "Gauteng",
      "zip": "0122",
      "country": "za",
      "email": "john.doe@example.com",
      "phone": "+27000000000",
      "fax": ""
    },
    "tech": {
      "firstname": "John",
      "lastname": "Doe",
      "company": "Example Inc.",
      "address1": "123 Main Street",
      "address2": "Suite 400",
      "suburb": "Mamelodi",
      "city": "Pretoria",
      "state": "Gauteng",
      "zip": "0122",
      "country": "za",
      "email": "john.doe@example.com",
      "phone": "+27000000000",
      "fax": ""
    }
  }
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=register&domain=ytttbetguys.co.za&years=1&testmode=true&contacts%5Badmin%5D%5Bfirstname%5D=John&contacts%5Badmin%5D%5Blastname%5D=Doe&contacts%5Badmin%5D%5Bcompany%5D=Example+Inc.&contacts%5Badmin%5D%5Baddress1%5D=123+Main+Street&contacts%5Badmin%5D%5Baddress2%5D=Suite+400&contacts%5Badmin%5D%5Bsuburb%5D=Mamelodi&contacts%5Badmin%5D%5Bcity%5D=Pretoria&contacts%5Badmin%5D%5Bstate%5D=Gauteng&contacts%5Badmin%5D%5Bzip%5D=0122&contacts%5Badmin%5D%5Bcountry%5D=za&contacts%5Badmin%5D%5Bemail%5D=john.doe%40example.com&contacts%5Badmin%5D%5Bphone%5D=%2B27000000000&contacts%5Badmin%5D%5Bfax%5D=&contacts%5Bbilling%5D%5Bfirstname%5D=John&contacts%5Bbilling%5D%5Blastname%5D=Doe&contacts%5Bbilling%5D%5Bcompany%5D=Example+Inc.&contacts%5Bbilling%5D%5Baddress1%5D=123+Main+Street&contacts%5Bbilling%5D%5Baddress2%5D=Suite+400&contacts%5Bbilling%5D%5Bsuburb%5D=Mamelodi&contacts%5Bbilling%5D%5Bcity%5D=Pretoria&contacts%5Bbilling%5D%5Bstate%5D=Gauteng&contacts%5Bbilling%5D%5Bzip%5D=0122&contacts%5Bbilling%5D%5Bcountry%5D=za&contacts%5Bbilling%5D%5Bemail%5D=john.doe%40example.com&contacts%5Bbilling%5D%5Bphone%5D=%2B27000000000&contacts%5Bbilling%5D%5Bfax%5D=&contacts%5Bregistrant%5D%5Bfirstname%5D=John&contacts%5Bregistrant%5D%5Blastname%5D=Doe&contacts%5Bregistrant%5D%5Bcompany%5D=Example+Inc.&contacts%5Bregistrant%5D%5Baddress1%5D=123+Main+Street&contacts%5Bregistrant%5D%5Baddress2%5D=Suite+400&contacts%5Bregistrant%5D%5Bsuburb%5D=Mamelodi&contacts%5Bregistrant%5D%5Bcity%5D=Pretoria&contacts%5Bregistrant%5D%5Bstate%5D=Gauteng&contacts%5Bregistrant%5D%5Bzip%5D=0122&contacts%5Bregistrant%5D%5Bcountry%5D=za&contacts%5Bregistrant%5D%5Bemail%5D=john.doe%40example.com&contacts%5Bregistrant%5D%5Bphone%5D=%2B27000000000&contacts%5Bregistrant%5D%5Bfax%5D=&contacts%5Btech%5D%5Bfirstname%5D=John&contacts%5Btech%5D%5Blastname%5D=Doe&contacts%5Btech%5D%5Bcompany%5D=Example+Inc.&contacts%5Btech%5D%5Baddress1%5D=123+Main+Street&contacts%5Btech%5D%5Baddress2%5D=Suite+400&contacts%5Btech%5D%5Bsuburb%5D=Mamelodi&contacts%5Btech%5D%5Bcity%5D=Pretoria&contacts%5Btech%5D%5Bstate%5D=Gauteng&contacts%5Btech%5D%5Bzip%5D=0122&contacts%5Btech%5D%5Bcountry%5D=za&contacts%5Btech%5D%5Bemail%5D=john.doe%40example.com&contacts%5Btech%5D%5Bphone%5D=%2B27000000000&contacts%5Btech%5D%5Bfax%5D=
```

### Example response

```json
{
  "status": "success",
  "microtime": 1.4395549297332764,
  "results_count": 3,
  "results": {
    "domain": "ytttbetguys.co.za",
    "autorenew": false,
    "expires": "2027-12-20 09:56:50"
  }
}
```

Existing domain error:

```json
{
  "status": "error",
  "microtime": 1.9318928718566895,
  "messages_count": 1,
  "messages": [
    "Failed to create ytttbetguys.co.za domain. Code: 2302. Reason: Object exists"
  ]
}
```

[PHP example](../examples/php/register.php) · [cURL example](../examples/curl/register.sh)

## Domain pricing

Action: `pricing`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `pricing` |

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "pricing"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=pricing
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.2537260055541992,
  "results_count": 7,
  "results": [
    {
      "tld": "co.za",
      "currency": "ZAR",
      "register": {
        "price": "99.00",
        "period_years": "1"
      },
      "renewal": {
        "price": "99.00",
        "period_years": "1"
      },
      "transfer": {
        "price": "0.00"
      },
      "restore": {
        "price": "400.00"
      },
      "whois_privacy": {
        "supported": false,
        "price": "0.00"
      }
    },
    {
      "tld": "web.za",
      "currency": "ZAR",
      "register": {
        "price": "99.00",
        "period_years": "1"
      },
      "renewal": {
        "price": "99.00",
        "period_years": "1"
      },
      "transfer": {
        "price": "0.00"
      },
      "restore": {
        "price": "400.00"
      },
      "whois_privacy": {
        "supported": false,
        "price": "0.00"
      }
    },
    {
      "tld": "org.za",
      "currency": "ZAR",
      "register": {
        "price": "99.00",
        "period_years": "1"
      },
      "renewal": {
        "price": "99.00",
        "period_years": "1"
      },
      "transfer": {
        "price": "0.00"
      },
      "restore": {
        "price": "400.00"
      },
      "whois_privacy": {
        "supported": false,
        "price": "0.00"
      }
    },
    {
      "tld": "net.za",
      "currency": "ZAR",
      "register": {
        "price": "99.00",
        "period_years": "1"
      },
      "renewal": {
        "price": "99.00",
        "period_years": "1"
      },
      "transfer": {
        "price": "0.00"
      },
      "restore": {
        "price": "400.00"
      },
      "whois_privacy": {
        "supported": false,
        "price": "0.00"
      }
    },
    {
      "tld": "com",
      "currency": "ZAR",
      "register": {
        "price": "269.00",
        "period_years": "1"
      },
      "renewal": {
        "price": "269.00",
        "period_years": "1"
      },
      "transfer": {
        "price": "269.00"
      },
      "restore": {
        "price": "2,050.00"
      },
      "whois_privacy": {
        "supported": false,
        "price": "0.00"
      }
    },
    {
      "tld": "org",
      "currency": "ZAR",
      "register": {
        "price": "299.00",
        "period_years": "1"
      },
      "renewal": {
        "price": "299.00",
        "period_years": "1"
      },
      "transfer": {
        "price": "299.00"
      },
      "restore": {
        "price": "1,900.00"
      },
      "whois_privacy": {
        "supported": false,
        "price": "0.00"
      }
    },
    {
      "tld": "net",
      "currency": "ZAR",
      "register": {
        "price": "299.00",
        "period_years": "1"
      },
      "renewal": {
        "price": "299.00",
        "period_years": "1"
      },
      "transfer": {
        "price": "299.00"
      },
      "restore": {
        "price": "2,400.00"
      },
      "whois_privacy": {
        "supported": false,
        "price": "0.00"
      }
    }
  ]
}
```

Prices are strings and may include thousands separators. Currency is ZAR; VAT treatment is not established.

[PHP example](../examples/php/pricing.php) · [cURL example](../examples/curl/pricing.sh)

## Renew domain

Action: `renew`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `renew` |
| `domain` | `ytttbetguys.co.za` |
| `years` | `1` |
| `testmode` | `1` |

**Caution:** This operation may change registry state or incur charges. Confirm test-mode behavior before executing.

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "renew",
  "domain": "ytttbetguys.co.za",
  "years": 1,
  "testmode": 1
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=renew&domain=ytttbetguys.co.za&years=1&testmode=1
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.8615949153900146,
  "results_count": 1,
  "results": [
    "Domain renew success"
  ]
}
```

[PHP example](../examples/php/renew.php) · [cURL example](../examples/curl/renew.sh)


## Transfer domain

Request a domain transfer using `action=transfer`. The `eppkey` parameter contains the transfer authorisation (EPP/Auth) code. For `.co.za`, `.org.za`, `.net.za` and `.web.za`, a transfer code is not required; send an empty string. For other TLDs, check the `requires_eppkey` field from domain search; exact requirements for other TLDs have not been confirmed.

| Parameter | Value / type | Requirement |
|---|---|---|
| `endpoint` | `domains` | Required |
| `action` | `transfer` | Required |
| `domain` | Domain name | Required |
| `eppkey` | String | Conditional; empty for the four TLDs above |
| `testmode` | `true` | Supplied example; default and behavior unverified |

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "transfer",
  "domain": "xiigroup.co.za",
  "eppkey": "",
  "testmode": true
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=transfer&domain=xiigroup.co.za&eppkey=&testmode=true
```

### Error response: already managed by requester

```json
{
  "status": "error",
  "microtime": 0.6229760646820068,
  "messages_count": 2,
  "messages": [
    "Object is not eligible for transfer",
    "Cannot transfer domain, requester is already owner/reseller, Domain: 'xiigroup.co.za', Owner: 'example-reseller'"
  ]
}
```

The owner identifier is anonymized for public documentation. Check `status` and process all entries in `messages`. Do not retry an already-managed domain blindly. A successful transfer response and transfer completion workflow have not yet been supplied. Confirm test-mode behavior before submitting any transfer request.

Examples: [PHP](../examples/php/transfer.php) · [cURL](../examples/curl/transfer.sh).

## Domain information

Retrieve information for a domain, including its status, registrar identifiers, contact IDs, lifecycle dates, nameservers and auto-renewal setting.

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "info",
  "testmode": false,
  "domain": "xiigroup.co.za"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=info&testmode=false&domain=xiigroup.co.za
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.1986229419708252,
  "results_count": 7,
  "results": {
    "id": 1,
    "status": "inactive,clientTransferProhibited,pendingDelete",
    "registrars": {
      "current": "proactivtr2wha",
      "creating": "proactivtr2wha",
      "updating": "proactivtr2wha"
    },
    "contacts": {
      "registrant": "C-899-08176403",
      "admin": "C-899-08176403",
      "tech": "C-899-08176403",
      "billing": "C-899-08176403"
    },
    "dates": {
      "created": "2025-12-24T07:42:51Z",
      "updated": "2026-12-29T07:45:09Z",
      "expiry": "2026-12-24T07:42:51Z",
      "transfered": ""
    },
    "nameservers": {
      "1": "ns1.cpns.host",
      "2": "ns2.cpns.zone",
      "3": "ns3.cpns.host",
      "4": "ns4.cpns.zone"
    },
    "autorenew": "false"
  }
}
```

The response uses the field name `transfered` exactly as returned by the API. The `status` value is a comma-separated string of status flags. `autorenew` is represented as a string in this example, not a JSON boolean. Treat dates as UTC timestamps because the supplied values end in `Z`. Contact values are identifiers, not the contact's full personal details.

[PHP example](../examples/php/info.php) · [cURL example](../examples/curl/info.sh)

## Transfer unlock

Request that the domain's transfer lock be removed. The supplied response indicates that a registry update is pending; it does not prove that the domain is already unlocked.

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "transfer_unlock",
  "testmode": false,
  "domain": "xiigroup.co.za"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=transfer_unlock&testmode=false&domain=xiigroup.co.za
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.23162412643432617,
  "results_count": 1,
  "results": [
    "Domain update action 'PendingUpdate' pending"
  ]
}
```

A successful API response here means the update action was accepted/pended. Verify the resulting domain status with `action=info` before assuming the transfer lock has been removed.

[PHP example](../examples/php/transfer-unlock.php) · [cURL example](../examples/curl/transfer-unlock.sh)

## Transfer lock

Request that the domain's transfer lock be enabled. The supplied response indicates that a registry update is pending; it does not prove that the domain is already locked.

### JSON payload

```json
{
  "endpoint": "domains",
  "action": "transfer_lock",
  "testmode": false,
  "domain": "xiigroup.co.za"
}
```

### Key=value payload (URL-encoded)

```text
endpoint=domains&action=transfer_lock&testmode=false&domain=xiigroup.co.za
```

### Example response

```json
{
  "status": "success",
  "microtime": 0.23162412643432617,
  "results_count": 1,
  "results": [
    "Domain update action 'PendingUpdate' pending"
  ]
}
```

A successful API response here means the update action was accepted/pended. Verify the resulting domain status with `action=info` before assuming the transfer lock has been enabled.

[PHP example](../examples/php/transfer-lock.php) · [cURL example](../examples/curl/transfer-lock.sh)
