# PHP examples

Requires PHP with cURL. Set credentials as environment variables, then run `php examples/php/search.php` from the repository root. Mutation scripts require `ALLOW_MUTATION=yes`; this is a local guard, not an API sandbox guarantee. The bundled client is adapted from the supplied PHP class with TLS verification enabled and redirects disabled.

For transfer examples, set `UPSTREAMOS_DOMAIN` and optionally `UPSTREAMOS_EPPKEY` (empty when not required). Never commit transfer codes.
