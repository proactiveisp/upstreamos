#!/usr/bin/env bash
set -euo pipefail
[[ "${ALLOW_MUTATION:-}" == yes ]] || { echo "Set ALLOW_MUTATION=yes only after confirming the target domain and operation"; exit 1; }
curl --user "${UPSTREAMOS_USERNAME:?}:${UPSTREAMOS_PASSWORD:?}" \
  --data-urlencode 'endpoint=domains' \
  --data-urlencode 'action=transfer_unlock' \
  --data-urlencode 'testmode=false' \
  --data-urlencode "domain=${UPSTREAMOS_DOMAIN:?}" \
  https://za.proactiveisp.com/api/
