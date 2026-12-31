#!/usr/bin/env bash
set -euo pipefail
[[ "${ALLOW_MUTATION:-}" == yes ]] || { echo "Set ALLOW_MUTATION=yes only after verifying test mode"; exit 1; }
curl --user "${UPSTREAMOS_USERNAME:?}:${UPSTREAMOS_PASSWORD:?}" \
  --data-urlencode 'endpoint=domains' \
  --data-urlencode 'action=delete' \
  --data-urlencode 'domain=ytttbetguys.co.za' \
  --data-urlencode 'testmode=true' \
  https://za.proactiveisp.com/api/
