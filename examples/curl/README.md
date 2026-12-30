# cURL examples

Set credentials in environment variables and run `bash examples/curl/search.sh`. Mutation scripts require `ALLOW_MUTATION=yes`. Confirm test-mode behavior first.

For transfer examples, set `UPSTREAMOS_DOMAIN` and optionally `UPSTREAMOS_EPPKEY` (empty when not required). Never commit transfer codes.

Domain information is read-only. Transfer lock and unlock scripts are state-changing operations and require `ALLOW_MUTATION=yes`; both use `testmode=false` as in the supplied examples. Verify the result using the domain info action.


## Hosting

- `hosting-create.sh` – create hosting (`shared`, `saas`, `email` or `vps`).
- `hosting-change.sh` – schedule a change to the package name for an existing hosting ID; guarded by `ALLOW_MUTATION=yes`.
- `hosting-delete.sh` – schedule cancellation using the hosting ID returned by create; guarded by `ALLOW_MUTATION=yes`.
