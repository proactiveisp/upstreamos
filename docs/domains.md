# Domains API

Endpoint: `domains`. All requests below use POST form encoding and [Basic authentication](authentication.md). Examples are supplied API responses, not live tests. Prices are illustrative, not guaranteed current.

## Single domain search

Action: `search`.

| Parameter | Example |
|---|---|
| `endpoint` | `domains` |
| `action` | `search` |
| `testmode` | `false` |
| `domain` | `xiigroupp.co.za` |

### Form payload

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

### Form payload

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

### Form payload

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

### Form payload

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

### Form payload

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

### Form payload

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

### Form payload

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

