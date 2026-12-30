# Responses and errors

Responses are JSON, but the top-level JSON shape can vary. Inspect the returned value before reading fields.

## Structured response

A structured response commonly contains `status` (`success` or `error`), `microtime`, and either `results` or `messages`. `results` may be an object, an array of objects or an array of strings. `messages_count` and `results_count` are supplied by the API; do not assume `results_count` always equals the number of returned domain records (the supplied single-domain search example returns `11` alongside one result object). The unit of `microtime` and HTTP status mappings have not been confirmed.

## Debug-dependent error response shape

The optional `debug` parameter is available across all endpoints. Based on the supplied examples:

- With `debug=true` or `debug=1`, an error was returned as a structured object with `status`, `microtime`, `messages_count` and `messages`.
- With `debug=false` or `debug=0`, an error was returned as a JSON array of message strings.
- The default response shape when `debug` is omitted has not been confirmed.

Example structured error (`debug=true`):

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

Example array error (`debug=false`):

```json
[
  "(XID eyhv4x) The domain \"yvvtttbetguys.co.za\" already exists in the userdata."
]
```

The XID is an example diagnostic identifier. Do not hardcode it. When writing a general-purpose client, handle both JSON objects and arrays, and check for transport errors and invalid JSON separately.

## Error-handling guidance

1. Decode the response as JSON and check whether the top-level value is an object or an array.
2. For an object, inspect `status`; when it is `error`, read all entries in `messages`.
3. For an array, treat its entries as returned messages; do not assume a `status` property exists.
4. Preserve diagnostic message text, including any XID, when logging or reporting an error.
5. Do not automatically retry mutations after timeouts; reconcile their outcome first.
