# PHP examples

Requires PHP with cURL. Set credentials as environment variables, then run `php examples/php/search.php` from the repository root. Mutation scripts require `ALLOW_MUTATION=yes`; this is a local guard, not an API sandbox guarantee. The bundled client is adapted from the supplied PHP class with TLS verification enabled and redirects disabled.

For transfer examples, set `UPSTREAMOS_DOMAIN` and optionally `UPSTREAMOS_EPPKEY` (empty when not required). Never commit transfer codes.

Domain information is read-only. Transfer lock and unlock scripts are state-changing operations and require `ALLOW_MUTATION=yes`; both use `testmode=false` as in the supplied examples. Verify the result using the domain info action.


## Hosting

- `hosting-create.php` – create hosting (`shared`, `saas`, `email` or `vps`).
- `hosting-change.php` – schedule a change to the package name for an existing hosting ID; guarded by `ALLOW_MUTATION=yes`.
- `hosting-delete.php` – schedule cancellation using the hosting ID returned by create; guarded by `ALLOW_MUTATION=yes`.
