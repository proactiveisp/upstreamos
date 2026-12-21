# Responses and errors

Responses are JSON. Inspect `status` (`success` or `error`), not only HTTP status. `microtime` is numeric; its unit is not confirmed. `results` may be an object, array of objects or array of strings. `results_count` is not necessarily the number of returned domains: the single search example returns 11 with one object. Errors contain `messages_count` and `messages`. HTTP status mappings are not supplied. Handle transport failures and invalid JSON separately. Do not automatically retry mutations after timeouts; reconcile their outcome first.
